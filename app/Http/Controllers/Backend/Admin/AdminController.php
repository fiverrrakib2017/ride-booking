<?php

namespace App\Http\Controllers\Backend\Admin;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Customer_Invoice;
use App\Models\Pop_area;
use App\Models\Product;
use App\Models\Product_Order;
use Illuminate\Support\Facades\DB;
use App\Models\Supplier;
use App\Models\Router;
use App\Models\Customer_recharge;
use App\Models\Ticket;
use App\Models\Admin;
use App\Models\Login_log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use App\Services\DateService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use function App\Helpers\customer_bill_generate;
use function App\Helpers\get_customer_status;
use function App\Helpers\customer_over_due_list;
use App\Services\RouterosAPI;
use App\Models\Radius\Radacct;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
class AdminController extends Controller
{
    protected $dateService;

    public function __construct(DateService $dateService)
    {
        $this->dateService = $dateService;
    }
    public function login_form(){
        return view('Backend.Pages.Login.Login');
    }

    public function get_data(Request $request) {
        if ($request->data == 'customer_status_data') {
            $pop_id=Auth::guard('admin')->user()->pop_id ?? null;
           return get_customer_status($pop_id);
        }
    }

    public function login_functionality(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $request->input('login');
        $password = $request->input('password');

        /*------- Try Admin Login Only ------*/
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            if (Auth::guard('admin')->attempt(['email' => $login, 'password' => $password])) {
                $request->session()->regenerate();
                Cache::flush();

                /*----- Store Log -----*/
                $log = new Login_log();
                $log->user_type  = 'admin';
                $log->user_id    = Auth::guard('admin')->user()->id;
                $log->username   = $login;
                $log->ip_address = $request->ip();
                $log->user_agent = $request->userAgent();
                $log->session_id = session()->getId();
                $log->status     = 'success';
                $log->login_at   = now();
                $log->save();

                return redirect()->intended(route('admin.dashboard'));
            }
        }

        /**---------- Failed Login -----------*/
        $log = new Login_log();
        $log->user_type  = 'unknown';
        $log->user_id    = null;
        $log->username   = $login;
        $log->ip_address = $request->ip();
        $log->user_agent = $request->userAgent();
        $log->session_id = session()->getId();
        $log->status     = 'failed';
        $log->login_at   = now();
        $log->save();

        return back()->with('error-message', 'Invalid Email or Password')->withInput();
    }
    public function autologin(Request $request, $id)
    {
        if (! $request->hasValidSignature()) {
            abort(401, 'Invalid or expired login link.');
        }

        $customer = Customer::where('id', $id)->where('is_delete', 0)->firstOrFail();

        Auth::guard('customer')->logout();
        $request->session()->flush();
        $request->session()->regenerate();

        Auth::guard('customer')->login($customer);

        $request->session()->forget('url.intended');

        /*----- Store Log -----*/
        $log = new Login_log();
        $log->user_type  = 'customer';
        $log->user_id    = $customer->id;
        $log->username   = $customer->username;
        $log->ip_address = $request->ip();
        $log->user_agent = $request->userAgent();
        $log->session_id = session()->getId();
        $log->status     = 'success';
        $log->login_at   = now();
        $log->save();

        return redirect()->route('customer.portal');
    }
    public function dashboard()
    {
        /*-------Forget Permission Cache---------*/
        app(\Spatie\Permission\PermissionRegistrar::class)
        ->forgetCachedPermissions();

        $branch_user_id = Auth::guard('admin')->user()->pop_id ?? null;

        $now = now();

        /* ------- POP Branch Area -------*/
        $total_area = Pop_area::when($branch_user_id, fn ($q) => $q->where('pop_id', $branch_user_id))->count();

        /* ------- Tickets Statistics -------*/
        $ticketStats = Ticket::when($branch_user_id, fn ($q) => $q->where('pop_id', $branch_user_id))
            ->selectRaw("
                COUNT(*) as tickets,
                COALESCE(SUM(status = 1), 0) as ticket_completed,
                COALESCE(SUM(status = 0), 0) as ticket_pending
            ")->first();

        /* ------- Connection Charge & Monthly Bills -------*/
        $customerStats = Customer::when($branch_user_id, fn ($q) => $q->where('pop_id', $branch_user_id))
            ->selectRaw("
                COALESCE(SUM(amount), 0) as monthly_bills,
                COALESCE(SUM(CASE WHEN MONTH(created_at) = ? AND YEAR(created_at) = ? THEN con_charge ELSE 0 END), 0) as connection_charge
            ", [$now->month, $now->year])
            ->first();

        /* ------- Recharge Statistics -------*/
        $rechargeStats = Customer_recharge::when($branch_user_id, fn ($q) => $q->where('pop_id', $branch_user_id))
            ->whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->selectRaw("
                COALESCE(SUM(CASE WHEN transaction_type != 'due_paid' THEN amount ELSE 0 END), 0) as total_recharged,
                COALESCE(SUM(CASE WHEN transaction_type != 'credit' THEN amount ELSE 0 END), 0) as totalPaid,
                COALESCE(SUM(CASE WHEN transaction_type = 'credit' THEN amount ELSE 0 END), 0) as get_total_due,
                COALESCE(SUM(CASE WHEN transaction_type = 'due_paid' THEN amount ELSE 0 END), 0) as duePaid
            ")->first();

        /* -------- Calculate Totals & Unpaid Bills --------*/
        $totalDue = ($rechargeStats->get_total_due ?? 0) - ($rechargeStats->duePaid ?? 0);
        $filter   = array_filter(['pop_id' => $branch_user_id]);

        $unpaid_bill   = customer_bill_generate('summary', $filter);
        $over_due_bill = customer_over_due_list('summary', $filter);

        /* ------ Render View ------- */
        return view('Backend.Pages.Dashboard.index', [
            'total_area'        => $total_area,
            'tickets'           => $ticketStats->tickets ?? 0,
            'ticket_completed'  => $ticketStats->ticket_completed ?? 0,
            'ticket_pending'    => $ticketStats->ticket_pending ?? 0,
            'monthly_bills'     => $customerStats->monthly_bills ?? 0,
            'connection_charge' => $customerStats->connection_charge ?? 0,
            'total_recharged'   => $rechargeStats->total_recharged ?? 0,
            'totalPaid'         => $rechargeStats->totalPaid ?? 0,
            'get_total_due'     => $rechargeStats->get_total_due ?? 0,
            'duePaid'           => $rechargeStats->duePaid ?? 0,
            'totalDue'          => $totalDue,
            'unpaid_bill'       => $unpaid_bill,
            'over_due_bill'     => $over_due_bill,
        ]);
    }
    public function server_info()
    {
        $ramUsage = shell_exec("free -m | awk 'NR==2{printf \"%.2f\", $3*100/$2 }'");
        $cpuUsage = shell_exec("top -bn1 | grep 'Cpu(s)' | awk '{print 100 - $8}'");
        $diskUsage = shell_exec("df -h / | awk 'NR==2{print $5}'");

        $ramInfo = shell_exec("free -m | awk 'NR==2{print $2 \",\" $3}'");
        list($totalRam, $usedRam) = explode(',', trim($ramInfo));

        $cpuCores = trim(shell_exec("nproc"));
        $cpuModel = trim(shell_exec("lscpu | grep 'Model name' | awk -F ':' '{print $2}'"));

        $diskInfo = shell_exec("df -h / | awk 'NR==2{print $2 \",\" $3}'");
        list($diskTotal, $diskUsed) = explode(',', trim($diskInfo));

        $uptime = shell_exec("uptime -p");
        $hostname = shell_exec("hostname");

        return response()->json([
            'ram_usage' => trim($ramUsage) . '%',
            'ram_total' => $totalRam . ' MB',
            'ram_used' => $usedRam . ' MB',

            'cpu_usage' => trim($cpuUsage) . '%',
            'cpu_cores' => $cpuCores,
            'cpu_model' => $cpuModel,

            'disk_usage' => trim($diskUsage),
            'disk_total' => $diskTotal,
            'disk_used' => $diskUsed,

            'uptime' => trim($uptime),
            'hostname' => trim($hostname),
        ]);
    }

    public function api_login(Request $request)
    {
        // return response()->json([
        //     'method' => $request->method(),
        //     'data'   => $request->all(),
        //     'headers' => $request->headers->all(),
        // ]);
        $request->validate([
            'login'    => 'required|string', // username or email
            'password' => 'required|string',
        ]);

        $login = $request->input('login');
        $password = $request->input('password');

        $admin = Admin::where('email', $login)
                    ->orWhere('username', $login)
                    ->first();

        if (! $admin || ! Hash::check($password, $admin->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Create token for API access
        $token = $admin->createToken('admin-api-token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'admin' => $admin,
            'token' => $token
        ]);
    }
    public function api_logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout successful',
        ]);
    }
    public function logout(){
        $sessionId = session()->getId();

        $log = Login_log::where('session_id', $sessionId)
            ->where('user_type', 'admin')
            ->whereNull('logout_at')
            ->latest()
            ->first();

        if ($log) {

            $log->logout_at = now();

            $log->save();
        }

        Auth::guard('admin')->logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}

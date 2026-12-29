<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\VehicleType;
use App\Models\Location;
use App\Models\User;
use App\Models\Ride;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
class AdminController extends Controller
{

    public function login_form(){
        return view('Backend.Pages.Login.Login');
    }

    public function login_functionality(Request $request)
    {
        $request->validate([
            'username'  => 'required|string',
            'password'  => 'required|string',
        ]);

        $credentials = $request->only('username', 'password');
        $guard = $request->user_type ?? 'admin';

        if (Auth::guard($guard)->attempt($credentials)) {
            $request->session()->regenerate();

            if ($guard === 'admin') {
                return redirect()->route('admin.dashboard');
            }
        }

        return back()
            ->withInput($request->only('username', 'user_type'))
            ->with('error-message', 'Invalid Username or Password');
    }
    public function dashboard()
    {
        $vehicleTypes = VehicleType::where('is_active', 1)->get();
        $locations    = Location::orderBy('label_bn')->get();
        $passengers   = User::where('role', 'rider_passenger')->where('status', 'active')->get();
        $drivers      = User::where('role', 'driver')->where('status', 'active')->get();

        return view('Backend.Pages.Dashboard.index', compact(
            'vehicleTypes',
            'locations',
            'passengers',
            'drivers'
        ));
    }
    public function get_data(Request $request)
    {
        $status = $request->get('status');

        $stats = [
            'total_rides'     => Ride::count(),
            'active_rides'    => Ride::whereIn('status', ['searching', 'accepted', 'ongoing'])->count(),
            'completed_rides' => Ride::where('status', 'completed')->count(),
            'cancelled_rides' => Ride::where('status', 'cancelled')->count(),
            'active_drivers'  => User::where('role', 'driver')->where('status', 'active')->count(),
            'revenue_bdt'     => number_format((float) Ride::where('status', 'completed')
                ->selectRaw('COALESCE(SUM(COALESCE(final_fare, estimated_fare)), 0) as total')
                ->value('total'), 2),
        ];

        $query = Ride::with(['passenger', 'driver', 'vehicleType'])->latest('id');

        if ($status && in_array($status, ['quoted', 'searching', 'accepted', 'ongoing', 'completed', 'cancelled'], true)) {
            $query->where('status', $status);
        }

        $rides = $query->limit(20)->get()->map(function ($ride) {
            return [
                'id'              => $ride->id,
                'ride_code'       => $ride->ride_code,
                'passenger_name'  => optional($ride->passenger)->full_name ?? 'N/A',
                'driver_name'     => optional($ride->driver)->full_name ?? 'Unassigned',
                'vehicle_name'    => optional($ride->vehicleType)->name_bn ?? 'N/A',
                'pickup_address'  => $ride->pickup_address,
                'dropoff_address' => $ride->dropoff_address,
                'distance_km'     => $ride->distance_km,
                'estimated_fare'  => number_format((float) $ride->estimated_fare, 2),
                'final_fare'      => $ride->final_fare !== null ? number_format((float) $ride->final_fare, 2) : null,
                'payment_method'  => $ride->payment_method,
                'payment_status'  => $ride->payment_status,
                'status'          => $ride->status,
                'created_at'      => optional($ride->created_at)->format('d M, h:i A'),
            ];
        });

        return response()->json([
            'stats' => $stats,
            'rides' => $rides,
        ]);
    }

    

    public function logout(){
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
}

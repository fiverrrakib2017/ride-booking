<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student_class;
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

        return view('Backend.Pages.Dashboard.index');
    }

    public function logout(){
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
}

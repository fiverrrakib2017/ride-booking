<?php

use App\Http\Controllers\Backend\Admin\AdminController;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
require __DIR__.'/Frontend.php';
/*Backend Route*/
Route::get('/admin/login', [AdminController::class, 'login_form'])->name('admin.login');
Route::post('login-functionality',[AdminController::class,'login_functionality'])->name('login.functionality');

Route::group(['middleware' => 'admin'], function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::get('/admin/get_dashboard_data', [AdminController::class, 'get_data'])->name('admin.dashboard.get_all_data');
    Route::post('/admin/rides', [AdminController::class, 'storeRide'])->name('admin.rides.store');
    Route::post('/admin/rides/{ride}/status', [AdminController::class, 'updateRideStatus'])->name('admin.rides.status');
    Route::get('/server-information', [AdminController::class, 'server_info'])->name('admin.server_info');
});



Route::get('/optimize',function(){
    Artisan::call('optimize:clear');
    return 'Optimize Clear Completed';
});
Route::get('/migrate', function () {
    Artisan::call('migrate');
    return 'Database Migration Completed';
});

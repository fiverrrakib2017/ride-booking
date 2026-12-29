<?php

use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\RideController;
use App\Http\Controllers\Backend\LocationController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\VehicleTypeController;
use App\Http\Controllers\Frontend\RideBookingController;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;


/*--------------Frontend Route---------------*/
Route::get('/', [RideBookingController::class, 'create'])->name('ride.book');
Route::post('/book-ride/estimate', [RideBookingController::class, 'estimateFare'])->name('ride.estimate');
Route::post('/book-ride/store', [RideBookingController::class, 'store'])->name('ride.store');
Route::post('/book-ride/status', [RideBookingController::class, 'updateStatus'])->name('ride.status');
/*--------------Backend Route---------------*/
Route::get('/admin/login', [AdminController::class, 'login_form'])->name('admin.login');
Route::post('login-functionality',[AdminController::class,'login_functionality'])->name('login.functionality');

Route::group(['middleware' => 'admin'], function () {


    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::get('/admin/get_dashboard_data', [AdminController::class, 'get_data'])->name('admin.dashboard.get_all_data');


    Route::post('/admin/rides', [AdminController::class, 'storeRide'])->name('admin.rides.store');
    Route::post('/admin/rides/{ride}/status', [AdminController::class, 'updateRideStatus'])->name('admin.rides.status');




    Route::get('/admin/rides', [RideController::class, 'index'])->name('admin.rides.index');
    Route::get('/admin/rides/data', [RideController::class, 'listData'])->name('admin.rides.data');
    Route::post('/admin/rides/{ride}/assign-driver', [RideController::class, 'assignDriver'])->name('admin.rides.assign_driver');
    Route::post('/admin/rides/{ride}/update-control', [RideController::class, 'updateControl'])->name('admin.rides.update_control');


    Route::get('/admin/vehicles', [VehicleTypeController::class, 'index'])->name('admin.vehicles.index');
    Route::get('/admin/vehicles/data', [VehicleTypeController::class, 'listData'])->name('admin.vehicles.data');
    Route::post('/admin/vehicles', [VehicleTypeController::class, 'store'])->name('admin.vehicles.store');
    Route::post('/admin/vehicles/{vehicleType}', [VehicleTypeController::class, 'update'])->name('admin.vehicles.update');
    Route::post('/admin/vehicles/{vehicleType}/toggle', [VehicleTypeController::class, 'toggleStatus'])->name('admin.vehicles.toggle');



    Route::get('/admin/locations', [LocationController::class, 'index'])->name('admin.locations.index');
    Route::get('/admin/locations/data', [LocationController::class, 'listData'])->name('admin.locations.data');
    Route::post('/admin/locations', [LocationController::class, 'store'])->name('admin.locations.store');
    Route::post('/admin/locations/{location}', [LocationController::class, 'update'])->name('admin.locations.update');
    Route::delete('/admin/locations/{location}', [LocationController::class, 'destroy'])->name('admin.locations.destroy');


    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/data', [UserController::class, 'listData'])->name('admin.users.data');
    Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::post('/admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::post('/admin/users/{user}/status', [UserController::class, 'updateStatus'])->name('admin.users.status');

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

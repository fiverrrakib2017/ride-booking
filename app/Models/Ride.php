<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ride extends Model
{
    use HasFactory;
    protected $fillable = [
        'ride_code',
        'client_request_key',
        'passenger_id',
        'driver_id',
        'vehicle_type_id',
        'pickup_address',
        'pickup_lat',
        'pickup_lng',
        'dropoff_address',
        'dropoff_lat',
        'dropoff_lng',
        'distance_km',
        'duration_min',
        'base_fare',
        'distance_fare',
        'time_fare',
        'estimated_fare',
        'final_fare',
        'payment_method',
        'payment_status',
        'status',
    ];

    public function passenger()
    {
        return $this->belongsTo(User::class, 'passenger_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class, 'vehicle_type_id');
    }

    public function statusLogs()
    {
        return $this->hasMany(RideStatusLog::class, 'ride_id')->latest('id');
    }
}

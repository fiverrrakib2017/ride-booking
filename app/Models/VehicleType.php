<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleType extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'code',
        'name_bn',
        'base_fare',
        'per_km_rate',
        'per_min_rate',
        'min_fare',
        'eta_min',
        'seats',
        'is_active',
    ];
}

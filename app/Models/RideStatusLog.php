<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RideStatusLog extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'ride_id',
        'from_status',
        'to_status',
        'changed_by',
        'note',
    ];
}

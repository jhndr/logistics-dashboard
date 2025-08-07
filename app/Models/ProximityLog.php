<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProximityLog extends Model
{
    protected $fillable = [
    'delivery_lat',
    'delivery_lng',
    'radius',
    'distance',
    'within_range',
];
}
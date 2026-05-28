<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeotaggingSetting extends Model
{
    protected $fillable = [
        'is_enabled',
        'latitude',
        'longitude',
        'radius',
        'location_name'
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
        'radius' => 'integer'
    ];
}

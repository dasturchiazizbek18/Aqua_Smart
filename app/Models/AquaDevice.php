<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AquaDevice extends Model
{
    protected $fillable = [
        'code',
        'name',
        'location_type',
        'water_level',
        'filter_efficiency',
        'pipe_status',
        'ultrasonic_status',
        'moisture_status',
        'filter_module_status',
        'wifi_status',
        'reclaimed_liters',
        'last_filter_changed_at',
        'is_primary',
    ];

    protected $casts = [
        'water_level' => 'integer',
        'filter_efficiency' => 'integer',
        'reclaimed_liters' => 'integer',
        'is_primary' => 'boolean',
        'last_filter_changed_at' => 'date',
    ];

    public function locationLabel(): string
    {
        return match ($this->location_type) {
            'school' => 'Maktab',
            'home' => 'Xonadon',
            'lab' => 'Laboratoriya',
            default => 'Obyekt',
        };
    }
}

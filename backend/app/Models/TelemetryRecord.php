<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TelemetryRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id', 'battery_percentage', 'battery_days_remaining',
        'sensor_lifespan_percentage', 'sensor_days_remaining',
        'temperature', 'humidity', 'raw_payload', 'recorded_at'
    ];

    protected $casts = [
        'raw_payload' => 'array',
        'recorded_at' => 'datetime',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }
}
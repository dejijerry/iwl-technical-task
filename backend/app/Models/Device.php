<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Device extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tenant_id', 'location_id', 'serial_number',
        'model', 'firmware_version', 'status', 'last_seen_at'
    ];

    protected $casts = [
        'last_seen_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function telemetry()
    {
        return $this->hasMany(TelemetryRecord::class);
    }

    public function latestTelemetry()
    {
        return $this->hasOne(TelemetryRecord::class)->latestOfMany('recorded_at');
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class)->latestOfMany();
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function latestOrder()
    {
        return $this->hasOne(Order::class)->latestOfMany();
    }
}
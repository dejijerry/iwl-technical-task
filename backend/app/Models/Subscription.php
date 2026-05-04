<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id', 'device_id', 'status',
        'plan_name', 'starts_at', 'expires_at', 'price', 'currency'
    ];

    protected $casts = [
        'starts_at' => 'date',
        'expires_at' => 'date',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
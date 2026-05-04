<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id', 'device_id', 'type', 'status',
        'tracking_number', 'carrier', 'estimated_delivery', 'notes'
    ];

    protected $casts = [
        'estimated_delivery' => 'date',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }
}
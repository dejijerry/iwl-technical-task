<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Location extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tenant_id', 'name', 'address', 'city', 'country', 'latitude', 'longitude'
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function devices()
    {
        return $this->hasMany(Device::class);
    }
}
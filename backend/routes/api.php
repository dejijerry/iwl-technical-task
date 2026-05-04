<?php

use App\Http\Controllers\Api\V1\DeviceController;
use Illuminate\Support\Facades\Route;

// This group will result in /api/v1/devices/...
Route::prefix('v1')->group(function () {
    Route::get('devices', [DeviceController::class, 'allDevices']);
    Route::get('devices/{id}/status', [DeviceController::class, 'status']);
    Route::post('devices/{id}/telemetry', [DeviceController::class, 'telemetry']);
});


Route::get('v1/home', function () {
    return 'Api is working';
});

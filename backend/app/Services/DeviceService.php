<?php

namespace App\Services;

use App\Models\Device;
use App\Models\TelemetryRecord;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DeviceService
{
    /**
     * Get all devices status payload for the UI widget
     */
public function getAllDevices(): array
{
    // 1. Execute the query to get a Collection
    $devices = Device::with([
        'location',
        'latestTelemetry',
        'subscription',
        'latestOrder',
    ])->get();

    // 2. Map over the collection to format each item
    return $devices->map(function ($device) {
        $telemetry    = $device->latestTelemetry;
        $subscription = $device->subscription;
        $order        = $device->latestOrder;

        return [
            'device' => [
                'id'               => $device->id,
                'serial_number'    => $device->serial_number,
                'model'            => $device->model,
                'firmware_version' => $device->firmware_version,
                'status'           => $device->status,
                'last_seen_at'     => $device->last_seen_at?->toIso8601String(),
            ],
            'location' => $device->location ? [
                'id'      => $device->location->id,
                'name'    => $device->location->name,
                'address' => $device->location->address,
                'city'    => $device->location->city,
                'country' => $device->location->country,
            ] : null,
            'telemetry' => $telemetry ? [
                'battery' => [
                    'percentage'     => $telemetry->battery_percentage,
                    'days_remaining' => $telemetry->battery_days_remaining,
                    'status'         => $this->getBatteryStatus($telemetry->battery_percentage),
                ],
                'sensor' => [
                    'lifespan_percentage' => $telemetry->sensor_lifespan_percentage,
                    'days_remaining'      => $telemetry->sensor_days_remaining,
                    'status'              => $this->getSensorStatus($telemetry->sensor_lifespan_percentage),
                ],
                'recorded_at' => $telemetry->recorded_at?->toIso8601String(),
            ] : null,
            'subscription' => $subscription ? [
                'status'            => $subscription->status,
                'plan_name'         => $subscription->plan_name,
                'expires_at'        => $subscription->expires_at?->toDateString(),
                'days_until_expiry' => $subscription->expires_at ? now()->diffInDays($subscription->expires_at, false) : null,
            ] : null,
            'replacement_order' => $order ? [
                'status'             => $order->status,
                'tracking_number'    => $order->tracking_number,
                'carrier'            => $order->carrier,
                'estimated_delivery' => $order->estimated_delivery?->toDateString(),
            ] : null,
        ];
    })->toArray(); // 3. Convert back to array for the response
}


    /**
     * Get full single device status payload for the UI widget
     */
    public function getDeviceStatus(int $deviceId, int $tenantId): array
    {
        $device = Device::with([
            'location',
            'latestTelemetry',
            'subscription',
            'latestOrder',
        ])
        ->where('tenant_id', $tenantId)
        ->findOrFail($deviceId);

        $telemetry    = $device->latestTelemetry;
        $subscription = $device->subscription;
        $order        = $device->latestOrder;

        return [
            'device' => [
                'id'               => $device->id,
                'serial_number'    => $device->serial_number,
                'model'            => $device->model,
                'firmware_version' => $device->firmware_version,
                'status'           => $device->status,
                'last_seen_at'     => $device->last_seen_at?->toIso8601String(),
            ],
            'location' => [
                'id'      => $device->location->id,
                'name'    => $device->location->name,
                'address' => $device->location->address,
                'city'    => $device->location->city,
                'country' => $device->location->country,
            ],
            'telemetry' => $telemetry ? [
                'battery' => [
                    'percentage'    => $telemetry->battery_percentage,
                    'days_remaining'=> $telemetry->battery_days_remaining,
                    'status'        => $this->getBatteryStatus($telemetry->battery_percentage),
                ],
                'sensor' => [
                    'lifespan_percentage' => $telemetry->sensor_lifespan_percentage,
                    'days_remaining'      => $telemetry->sensor_days_remaining,
                    'status'              => $this->getSensorStatus($telemetry->sensor_lifespan_percentage),
                ],
                'recorded_at' => $telemetry->recorded_at->toIso8601String(),
            ] : null,
            'subscription' => $subscription ? [
                'status'     => $subscription->status,
                'plan_name'  => $subscription->plan_name,
                'expires_at' => $subscription->expires_at->toDateString(),
                'days_until_expiry' => now()->diffInDays($subscription->expires_at, false),
            ] : null,
            'replacement_order' => $order ? [
                'status'             => $order->status,
                'tracking_number'    => $order->tracking_number,
                'carrier'            => $order->carrier,
                'estimated_delivery' => $order->estimated_delivery?->toDateString(),
            ] : null,
        ];
    }

    /**
     * Update device telemetry from webhook
     */
    public function updateTelemetry(int $deviceId, int $tenantId, array $data): TelemetryRecord
    {
        $device = Device::where('tenant_id', $tenantId)->findOrFail($deviceId);

        $telemetry = TelemetryRecord::create([
            'device_id'                  => $device->id,
            'battery_percentage'         => $data['battery_percentage'],
            'battery_days_remaining'     => $data['battery_days_remaining'],
            'sensor_lifespan_percentage' => $data['sensor_lifespan_percentage'],
            'sensor_days_remaining'      => $data['sensor_days_remaining'],
            'temperature'                => $data['temperature'] ?? null,
            'humidity'                   => $data['humidity'] ?? null,
            'raw_payload'                => $data,
            'recorded_at'                => now(),
        ]);

        // Update device status based on telemetry
        $device->update([
            'status'       => $this->deriveDeviceStatus($data),
            'last_seen_at' => now(),
        ]);

        return $telemetry;
    }

    private function getBatteryStatus(int $percentage): string
    {
        return match(true) {
            $percentage > 50 => 'healthy',
            $percentage > 20 => 'warning',
            default          => 'critical',
        };
    }

    private function getSensorStatus(int $percentage): string
    {
        return match(true) {
            $percentage > 30 => 'healthy',
            $percentage > 10 => 'warning',
            default          => 'critical',
        };
    }

    private function deriveDeviceStatus(array $data): string
    {
        if ($data['battery_percentage'] < 10 || $data['sensor_lifespan_percentage'] < 5) {
            return 'critical';
        }
        if ($data['battery_percentage'] < 25 || $data['sensor_lifespan_percentage'] < 15) {
            return 'warning';
        }
        return 'online';
    }
}
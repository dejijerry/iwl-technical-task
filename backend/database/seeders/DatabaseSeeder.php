<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\Location;
use App\Models\Order;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\TelemetryRecord;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // -----------------------------------------------
        // DEVICE 1 — Exact Figma data (Avenue du Président René Coty)
        // -----------------------------------------------
        $tenant1 = Tenant::create([
            'name'      => 'Intellitect Client',
            'slug'      => 'intellitect-client',
            'email'     => 'admin@intellitect-client.com',
            'plan'      => 'professional',
            'is_active' => true,
        ]);

        $location1 = Location::create([
            'tenant_id' => $tenant1->id,
            'name'      => 'Président René Coty Station',
            'address'   => 'Avenue du Président René Coty',
            'city'      => 'Paris',
            'country'   => 'France',
            'latitude'  => 48.8272,
            'longitude' => 2.3398,
        ]);

        $device1 = Device::create([
            'tenant_id'        => $tenant1->id,
            'location_id'      => $location1->id,
            'serial_number'    => 'IWL-2024-D001',
            'model'            => 'Intellisonde DI',
            'firmware_version' => '2.1.4',
            'status'           => 'online',
            'last_seen_at'     => now()->subMinutes(5),
        ]);

        TelemetryRecord::create([
            'device_id'                  => $device1->id,
            'battery_percentage'         => 79,
            'battery_days_remaining'     => 79,
            'sensor_lifespan_percentage' => 15,
            'sensor_days_remaining'      => 2,
            'temperature'                => 21.3,
            'humidity'                   => 58.2,
            'raw_payload'                => ['source' => 'figma_seed'],
            'recorded_at'                => now(),
        ]);

        Subscription::create([
            'tenant_id'  => $tenant1->id,
            'device_id'  => $device1->id,
            'status'     => 'active',
            'plan_name'  => 'SondeCare+',
            'starts_at'  => now()->subYear(),
            'expires_at' => now()->addYear(),
            'price'      => 99.99,
            'currency'   => 'GBP',
        ]);

        Order::create([
            'tenant_id'          => $tenant1->id,
            'device_id'          => $device1->id,
            'type'               => 'replacement',
            'status'             => 'delivered',
            'tracking_number'    => 'DHL123456789',
            'carrier'            => 'DHL',
            'estimated_delivery' => '2026-03-04',
            'notes'              => 'Hardware replacement for sensor unit',
        ]);

        // -----------------------------------------------
        // DEVICES 2–10 — 9 more devices across locations
        // -----------------------------------------------
        $devices = [
            [
                'location' => 'Rue de la Paix',
                'city'     => 'Paris',
                'serial'   => 'IWL-2024-D002',
                'battery'  => 92,
                'bat_days' => 92,
                'sensor'   => 65,
                'sen_days' => 65,
                'status'   => 'online',
                'plan'     => 'SondeCare+',
                'sub'      => 'active',
                'order'    => 'delivered',
                'delivery' => '2026-02-15',
            ],
            [
                'location' => 'Boulevard Haussmann',
                'city'     => 'Paris',
                'serial'   => 'IWL-2024-D003',
                'battery'  => 45,
                'bat_days' => 45,
                'sensor'   => 30,
                'sen_days' => 30,
                'status'   => 'warning',
                'plan'     => 'SondeCare+',
                'sub'      => 'active',
                'order'    => 'pending',
                'delivery' => null,
            ],
            [
                'location' => 'Place de la Bastille',
                'city'     => 'Paris',
                'serial'   => 'IWL-2024-D004',
                'battery'  => 8,
                'bat_days' => 8,
                'sensor'   => 5,
                'sen_days' => 5,
                'status'   => 'critical',
                'plan'     => 'SondeCare Basic',
                'sub'      => 'active',
                'order'    => 'shipped',
                'delivery' => '2026-05-10',
            ],
            [
                'location' => 'Quai de la Tournelle',
                'city'     => 'Paris',
                'serial'   => 'IWL-2024-D005',
                'battery'  => 55,
                'bat_days' => 55,
                'sensor'   => 48,
                'sen_days' => 48,
                'status'   => 'online',
                'plan'     => 'SondeCare+',
                'sub'      => 'expiring_soon',
                'order'    => 'delivered',
                'delivery' => '2026-01-20',
            ],
            [
                'location' => 'Avenue des Champs-Élysées',
                'city'     => 'Paris',
                'serial'   => 'IWL-2024-D006',
                'battery'  => 100,
                'bat_days' => 100,
                'sensor'   => 90,
                'sen_days' => 90,
                'status'   => 'online',
                'plan'     => 'SondeCare+',
                'sub'      => 'active',
                'order'    => 'delivered',
                'delivery' => '2025-12-01',
            ],
            [
                'location' => 'Rue Saint-Antoine',
                'city'     => 'Paris',
                'serial'   => 'IWL-2024-D007',
                'battery'  => 22,
                'bat_days' => 22,
                'sensor'   => 12,
                'sen_days' => 12,
                'status'   => 'warning',
                'plan'     => 'SondeCare Basic',
                'sub'      => 'active',
                'order'    => 'pending',
                'delivery' => null,
            ],
            [
                'location' => 'Pont Neuf',
                'city'     => 'Paris',
                'serial'   => 'IWL-2024-D008',
                'battery'  => 67,
                'bat_days' => 67,
                'sensor'   => 55,
                'sen_days' => 55,
                'status'   => 'online',
                'plan'     => 'SondeCare+',
                'sub'      => 'active',
                'order'    => 'delivered',
                'delivery' => '2026-03-28',
            ],
            [
                'location' => 'Gare du Nord',
                'city'     => 'Paris',
                'serial'   => 'IWL-2024-D009',
                'battery'  => 3,
                'bat_days' => 3,
                'sensor'   => 2,
                'sen_days' => 2,
                'status'   => 'critical',
                'plan'     => 'SondeCare Basic',
                'sub'      => 'expired',
                'order'    => 'pending',
                'delivery' => null,
            ],
            [
                'location' => 'Tour Eiffel',
                'city'     => 'Paris',
                'serial'   => 'IWL-2024-D010',
                'battery'  => 88,
                'bat_days' => 88,
                'sensor'   => 76,
                'sen_days' => 76,
                'status'   => 'online',
                'plan'     => 'SondeCare+',
                'sub'      => 'active',
                'order'    => 'delivered',
                'delivery' => '2026-04-01',
            ],
        ];

        foreach ($devices as $index => $d) {

            // Re-use tenant1 for all devices (same organisation)
            $location = Location::create([
                'tenant_id' => $tenant1->id,
                'name'      => $d['location'],
                'address'   => $d['location'],
                'city'      => $d['city'],
                'country'   => 'France',
                'latitude'  => 48.8566 + ($index * 0.001),
                'longitude' => 2.3522 + ($index * 0.001),
            ]);

            $device = Device::create([
                'tenant_id'        => $tenant1->id,
                'location_id'      => $location->id,
                'serial_number'    => $d['serial'],
                'model'            => 'Intellisonde DI',
                'firmware_version' => '2.1.4',
                'status'           => $d['status'],
                'last_seen_at'     => now()->subMinutes(rand(1, 120)),
            ]);

            TelemetryRecord::create([
                'device_id'                  => $device->id,
                'battery_percentage'         => $d['battery'],
                'battery_days_remaining'     => $d['bat_days'],
                'sensor_lifespan_percentage' => $d['sensor'],
                'sensor_days_remaining'      => $d['sen_days'],
                'temperature'                => round(18 + ($index * 0.5), 1),
                'humidity'                   => round(55 + ($index * 0.8), 1),
                'raw_payload'                => ['source' => 'seeder'],
                'recorded_at'                => now(),
            ]);

            Subscription::create([
                'tenant_id'  => $tenant1->id,
                'device_id'  => $device->id,
                'status'     => $d['sub'],
                'plan_name'  => $d['plan'],
                'starts_at'  => now()->subYear(),
                'expires_at' => $d['sub'] === 'expired'
                    ? now()->subMonth()
                    : now()->addYear(),
                'price'      => $d['plan'] === 'SondeCare+' ? 99.99 : 49.99,
                'currency'   => 'GBP',
            ]);

            Order::create([
                'tenant_id'          => $tenant1->id,
                'device_id'          => $device->id,
                'type'               => 'replacement',
                'status'             => $d['order'],
                'tracking_number'    => 'TRK' . str_pad($index + 2, 8, '0', STR_PAD_LEFT),
                'carrier'            => 'DHL',
                'estimated_delivery' => $d['delivery'],
                'notes'              => 'Sensor replacement for device at ' . $d['location'],
            ]);
        }

        $this->command->info('Devices seeded successfully');
    }
}
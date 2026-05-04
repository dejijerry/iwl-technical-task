<?php

namespace Tests\Feature\Api;

use App\Models\Device;
use App\Models\Location;
use App\Models\Order;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\TelemetryRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeviceStatusTest extends TestCase
{
    use RefreshDatabase;

    protected $tenant;
    protected $device;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::factory()->create();
        $location = Location::factory()->create(['tenant_id' => $this->tenant->id]);

        $this->device = Device::factory()->create([
            'tenant_id'   => $this->tenant->id,
            'location_id' => $location->id,
            'status'      => 'online',
        ]);

        TelemetryRecord::factory()->create([
            'device_id'                  => $this->device->id,
            'battery_percentage'         => 79,
            'battery_days_remaining'     => 79,
            'sensor_lifespan_percentage' => 15,
            'sensor_days_remaining'      => 15,
            'recorded_at'                => now(),
        ]);

        Subscription::factory()->create([
            'tenant_id' => $this->tenant->id,
            'device_id' => $this->device->id,
            'status'    => 'active',
        ]);

        Order::factory()->create([
            'tenant_id' => $this->tenant->id,
            'device_id' => $this->device->id,
            'status'    => 'shipped',
        ]);
    }

    /** @test */
    public function it_returns_device_status_successfully()
    {
        $response = $this->getJson(
            "/api/v1/devices/{$this->device->id}/status",
            ['X-Tenant-ID' => $this->tenant->id]
        );

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         'device',
                         'location',
                         'telemetry' => ['battery', 'sensor'],
                         'subscription',
                         'replacement_order',
                     ],
                 ])
                 ->assertJson(['success' => true]);
    }

    /** @test */
    public function it_returns_404_for_device_not_belonging_to_tenant()
    {
        $otherTenant = Tenant::factory()->create();

        $response = $this->getJson(
            "/api/v1/devices/{$this->device->id}/status",
            ['X-Tenant-ID' => $otherTenant->id]
        );

        $response->assertStatus(404);
    }

    /** @test */
    public function it_returns_404_for_non_existent_device()
    {
        $response = $this->getJson(
            '/api/v1/devices/99999/status',
            ['X-Tenant-ID' => $this->tenant->id]
        );

        $response->assertStatus(404);
    }

    /** @test */
    public function it_accepts_telemetry_webhook_and_updates_device()
    {
        $response = $this->postJson(
            "/api/v1/devices/{$this->device->id}/telemetry",
            [
                'battery_percentage'         => 55,
                'battery_days_remaining'     => 55,
                'sensor_lifespan_percentage' => 40,
                'sensor_days_remaining'      => 40,
                'temperature'                => 22.1,
                'humidity'                   => 60.0,
            ],
            ['X-Tenant-ID' => $this->tenant->id]
        );

        $response->assertStatus(201)
                 ->assertJson(['success' => true]);
    }

    /** @test */
    public function it_rejects_telemetry_with_invalid_data()
    {
        $response = $this->postJson(
            "/api/v1/devices/{$this->device->id}/telemetry",
            ['battery_percentage' => 150],
            ['X-Tenant-ID' => $this->tenant->id]
        );

        $response->assertStatus(422);
    }
}

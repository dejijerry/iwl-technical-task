<?php

namespace Tests\Unit\Services;

use App\Models\Device;
use App\Models\Location;
use App\Models\Order;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\TelemetryRecord;
use App\Services\DeviceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeviceServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $service;
    protected $tenant;
    protected $device;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new DeviceService();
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
    public function it_returns_correct_device_status_structure()
    {
        $result = $this->service->getDeviceStatus($this->device->id, $this->tenant->id);

        $this->assertArrayHasKey('device', $result);
        $this->assertArrayHasKey('location', $result);
        $this->assertArrayHasKey('telemetry', $result);
        $this->assertArrayHasKey('subscription', $result);
        $this->assertArrayHasKey('replacement_order', $result);
    }

    /** @test */
    public function it_returns_correct_battery_percentage()
    {
        $result = $this->service->getDeviceStatus($this->device->id, $this->tenant->id);

        $this->assertEquals(79, $result['telemetry']['battery']['percentage']);
        $this->assertEquals(79, $result['telemetry']['battery']['days_remaining']);
    }

    /** @test */
    public function it_returns_critical_status_for_low_sensor_lifespan()
    {
        $result = $this->service->getDeviceStatus($this->device->id, $this->tenant->id);

        $this->assertEquals('critical', $result['telemetry']['sensor']['status']);
    }

    /** @test */
    public function it_throws_exception_for_device_belonging_to_wrong_tenant()
    {
        $otherTenant = Tenant::factory()->create();

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        $this->service->getDeviceStatus($this->device->id, $otherTenant->id);
    }

    /** @test */
    public function it_updates_telemetry_and_returns_record()
    {
        $telemetry = $this->service->updateTelemetry($this->device->id, $this->tenant->id, [
            'battery_percentage'         => 55,
            'battery_days_remaining'     => 55,
            'sensor_lifespan_percentage' => 40,
            'sensor_days_remaining'      => 40,
            'temperature'                => 21.5,
            'humidity'                   => 60.0,
        ]);

        $this->assertEquals(55, $telemetry->battery_percentage);
        $this->assertEquals($this->device->id, $telemetry->device_id);
    }

    /** @test */
    public function it_sets_device_status_to_warning_when_battery_is_low()
    {
        $this->service->updateTelemetry($this->device->id, $this->tenant->id, [
            'battery_percentage'         => 20,
            'battery_days_remaining'     => 20,
            'sensor_lifespan_percentage' => 50,
            'sensor_days_remaining'      => 50,
        ]);

        $this->device->refresh();
        $this->assertEquals('warning', $this->device->status);
    }
}

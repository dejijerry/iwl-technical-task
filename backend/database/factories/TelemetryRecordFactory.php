<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TelemetryRecordFactory extends Factory
{
    public function definition(): array
    {
        $battery    = $this->faker->numberBetween(10, 100);
        $sensor     = $this->faker->numberBetween(5, 100);

        return [
            'device_id'                  => \App\Models\Device::factory(),
            'battery_percentage'         => $battery,
            'battery_days_remaining'     => (int) ($battery * 0.79),
            'sensor_lifespan_percentage' => $sensor,
            'sensor_days_remaining'      => (int) ($sensor * 1.2),
            'temperature'                => $this->faker->randomFloat(1, 15, 35),
            'humidity'                   => $this->faker->randomFloat(1, 30, 80),
            'raw_payload'                => [],
            'recorded_at'                => now(),
        ];
    }
}
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DeviceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tenant_id'        => \App\Models\Tenant::factory(),
            'location_id'      => \App\Models\Location::factory(),
            'serial_number'    => strtoupper($this->faker->bothify('IWL-####-????')),
            'model'            => 'Intellisonde DI',
            'firmware_version' => $this->faker->semver(),
            'status'           => $this->faker->randomElement(['online', 'offline', 'warning', 'critical']),
            'last_seen_at'     => now()->subMinutes(rand(1, 60)),
        ];
    }
}
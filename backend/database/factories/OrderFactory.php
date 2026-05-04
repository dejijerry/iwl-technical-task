<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tenant_id'          => \App\Models\Tenant::factory(),
            'device_id'          => \App\Models\Device::factory(),
            'type'               => 'replacement',
            'status'             => $this->faker->randomElement(['pending', 'confirmed', 'shipped']),
            'tracking_number'    => strtoupper($this->faker->bothify('??##########')),
            'carrier'            => $this->faker->randomElement(['DHL', 'FedEx', 'Royal Mail', 'UPS']),
            'estimated_delivery' => now()->addDays(rand(2, 10)),
            'notes'              => $this->faker->sentence(),
        ];
    }
}
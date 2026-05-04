<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SubscriptionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tenant_id'  => \App\Models\Tenant::factory(),
            'device_id'  => \App\Models\Device::factory(),
            'status'     => $this->faker->randomElement(['active', 'expiring_soon', 'expired']),
            'plan_name'  => $this->faker->randomElement(['Standard', 'Professional', 'Enterprise']),
            'starts_at'  => now()->subYear(),
            'expires_at' => now()->addYear(),
            'price'      => $this->faker->randomElement([49.99, 99.99, 199.99]),
            'currency'   => 'GBP',
        ];
    }
}
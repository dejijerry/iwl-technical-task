<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LocationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tenant_id' => \App\Models\Tenant::factory(),
            'name'      => $this->faker->words(3, true),
            'address'   => $this->faker->streetAddress(),
            'city'      => $this->faker->city(),
            'country'   => $this->faker->country(),
            'latitude'  => $this->faker->latitude(),
            'longitude' => $this->faker->longitude(),
        ];
    }
}
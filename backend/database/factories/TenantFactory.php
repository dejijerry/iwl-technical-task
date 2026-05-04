<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TenantFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->company();
        return [
            'name'      => $name,
            'slug'      => Str::slug($name),
            'email'     => $this->faker->companyEmail(),
            'plan'      => $this->faker->randomElement(['standard', 'professional', 'enterprise']),
            'is_active' => true,
        ];
    }
}
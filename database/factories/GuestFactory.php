<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Guest>
 */
class GuestFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'institution' => fake()->company(),
            'visit_date' => fake()->date(),
            'purpose' => fake()->sentence(),
            'phone' => fake()->numerify('08##########'),
        ];
    }
}
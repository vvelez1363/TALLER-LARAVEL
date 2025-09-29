<?php

namespace Database\Factories;

use App\Models\Phone;
use Illuminate\Database\Eloquent\Factories\Factory;

class PhoneFactory extends Factory
{
    protected $model = Phone::class;

    public function definition(): array
    {
        return [
            'phone_brand' => fake()->company(),
            'phone_model' => fake()->word(),
            'phone_price' => fake()->randomFloat(2, 100, 2000),
            'phone_display_size' => fake()->numberBetween(4, 7),
            'phone_is_smartphone' => fake()->boolean(),
        ];
    }
}

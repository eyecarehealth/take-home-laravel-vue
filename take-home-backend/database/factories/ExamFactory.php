<?php

namespace Database\Factories;

use App\Enums\LateralityEnum;
use App\Models\exam;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<exam>
 */
class ExamFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'laterality' => fake()->optional()->randomElement(LateralityEnum::cases()),
            'comment' => fake()->sentence(),
            'group' => fake()->randomElement(LateralityEnum::cases()),
        ];
    }
}

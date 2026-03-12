<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Exam>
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
            'name' => $this->faker->word(),
            'laterality' => $this->faker->randomElement([
                'OD',
                'OE',
                'AO'
            ]),
            'comment' => $this->faker->sentence(),
            'group' => $this->faker->randomElement([
                'Individual',
                'Grupo 1',
                'Grupo 2',
                'Grupo 3',
                'Grupo 4',
                'Grupo 5'
            ])
        ];
    }
}

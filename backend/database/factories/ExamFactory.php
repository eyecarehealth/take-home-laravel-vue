<?php

namespace Database\Factories;

use App\Models\Exam;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExamFactory extends Factory
{
    protected $model = Exam::class;

    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'laterality' => fake()->randomElement([
                'OD',
                'OE',
                'AO'
            ]),
            'comment' => fake()->sentence(),
            'group' => fake()->randomElement([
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
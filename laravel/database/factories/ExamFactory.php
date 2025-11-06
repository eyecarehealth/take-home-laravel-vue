<?php

namespace Database\Factories;

use App\Models\Exam;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Exam>
 */
class ExamFactory extends Factory
{
    protected $model = Exam::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->sentence(3),
            'laterality' => $this->faker->optional()->randomElement(Exam::LATERALITIES),
            'comment' => $this->faker->sentence(8),
            'group' => $this->faker->randomElement(Exam::GROUPS),
        ];
    }
}


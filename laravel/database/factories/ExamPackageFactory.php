<?php

namespace Database\Factories;

use App\Models\ExamPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExamPackage>
 */
class ExamPackageFactory extends Factory
{
    protected $model = ExamPackage::class;

    public function definition(): array
    {
        return [
            'name' => 'Pacote ' . $this->faker->unique()->word(),
            'observations' => $this->faker->optional()->paragraph(),
        ];
    }
}


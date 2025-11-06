<?php

namespace Database\Factories;

use App\Models\ExamRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExamRequest>
 */
class ExamRequestFactory extends Factory
{
    protected $model = ExamRequest::class;

    public function definition(): array
    {
        return [
            'patient_name' => $this->faker->name(),
            'patient_document' => $this->faker->optional()->numerify('###.###.###-##'),
            'doctor_name' => 'Dr. ' . $this->faker->name(),
            'doctor_document' => $this->faker->optional()->numerify('##########'),
            'requested_at' => $this->faker->dateTimeBetween('-10 days', 'now'),
            'observations' => $this->faker->optional()->paragraph(),
        ];
    }
}


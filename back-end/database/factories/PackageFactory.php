<?php

namespace Database\Factories;

use App\Models\Exam;
use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Package>
 */
class PackageFactory extends Factory
{
    protected $model = Package::class;

    public function definition(): array
    {
        return [
            'name'         => 'Pacote ' . $this->faker->unique()->word,
            'observations' => $this->faker->optional()->sentence,
        ];
    }

    public function withExams(int $count = 3): static
    {
        return $this->afterCreating(function (Package $package) use ($count) {
            // Garante que existam exames suficientes
            $exams = Exam::inRandomOrder()->take($count)->get();

            if ($exams->count() < $count) {
                $needed = $count - $exams->count();
                $newExams = Exam::factory($needed)->create();
                $exams = $exams->merge($newExams);
            }

            $package->exams()->attach($exams->pluck('id'));
        });
    }
}

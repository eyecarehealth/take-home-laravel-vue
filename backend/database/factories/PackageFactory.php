<?php

namespace Database\Factories;

use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;

class PackageFactory extends Factory
{
    protected $model = Package::class;

    public function definition(): array
    {
        $packageNames = [
            'Pacote Glaucoma',
            'Pacote Retina',
            'Consulta Completa',
            'Exames Básicos',
            'Avaliação de Catarata',
            'Check-up Oftalmológico',
            'Exames de Córnea',
            'Avaliação Pediátrica'
        ];

        return [
            'name' => $this->faker->randomElement($packageNames),
            'observations' => $this->faker->optional(0.7)->sentence(15),
        ];
    }
}
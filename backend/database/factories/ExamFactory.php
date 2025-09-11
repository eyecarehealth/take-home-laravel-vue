<?php

namespace Database\Factories;

use App\Models\Exam;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExamFactory extends Factory
{
    protected $model = Exam::class;

    public function definition(): array
    {
        $lateralities = ['OD', 'OE', 'AO', null];
        $groups = ['Individual', 'Grupo 1', 'Grupo 2', 'Grupo 3', 'Grupo 4', 'Grupo 5'];
        
        $examNames = [
            'Fundoscopia',
            'Tonometria',
            'Campo Visual',
            'Refração',
            'Biomicroscopia',
            'Retinografia',
            'OCT',
            'Angiofluoresceinografia',
            'Paquimetria',
            'Topografia de Córnea'
        ];

        return [
            'name' => $this->faker->randomElement($examNames),
            'laterality' => $this->faker->randomElement($lateralities),
            'comment' => $this->faker->sentence(10),
            'group' => $this->faker->randomElement($groups),
        ];
    }
}
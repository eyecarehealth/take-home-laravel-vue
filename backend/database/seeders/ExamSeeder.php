<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Exam;

class ExamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $exams = [
            [
                'name' => 'Fundoscopia',
                'laterality' => 'AO',
                'comment' => 'Exame do fundo do olho para avaliação da retina',
                'group' => 'Individual',
            ],
            [
                'name' => 'Tonometria',
                'laterality' => 'AO',
                'comment' => 'Medição da pressão intraocular',
                'group' => 'Grupo 1',
            ],
            [
                'name' => 'Campo Visual',
                'laterality' => 'OD',
                'comment' => 'Avaliação do campo visual olho direito',
                'group' => 'Grupo 2',
            ],
            [
                'name' => 'Campo Visual',
                'laterality' => 'OE',
                'comment' => 'Avaliação do campo visual olho esquerdo',
                'group' => 'Grupo 2',
            ],
            [
                'name' => 'Refração',
                'laterality' => 'AO',
                'comment' => 'Exame de refração ocular',
                'group' => 'Grupo 1',
            ],
            [
                'name' => 'Biomicroscopia',
                'laterality' => 'AO',
                'comment' => 'Exame da estrutura anterior do olho',
                'group' => 'Individual',
            ],
            [
                'name' => 'Retinografia',
                'laterality' => 'OD',
                'comment' => 'Fotografia da retina do olho direito',
                'group' => 'Grupo 3',
            ],
            [
                'name' => 'Retinografia',
                'laterality' => 'OE',
                'comment' => 'Fotografia da retina do olho esquerdo',
                'group' => 'Grupo 3',
            ],
            [
                'name' => 'OCT',
                'laterality' => 'AO',
                'comment' => 'Tomografia de Coerência Óptica',
                'group' => 'Grupo 4',
            ],
            [
                'name' => 'Angiofluoresceinografia',
                'laterality' => 'AO',
                'comment' => 'Angiografia com fluoresceína',
                'group' => 'Grupo 5',
            ],
        ];

        foreach ($exams as $exam) {
            Exam::create($exam);
        }
    }
}

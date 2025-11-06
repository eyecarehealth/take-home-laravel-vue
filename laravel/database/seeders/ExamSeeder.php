<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    /**
     * Seed the exams catalog.
     */
    public function run(): void
    {
        $exams = [
            [
                'name' => 'Campimetria Computadorizada',
                'laterality' => 'AO',
                'group' => 'Grupo 1',
                'comment' => 'Avaliar campo visual completo.',
            ],
            [
                'name' => 'Paquimetria Ultrassônica',
                'laterality' => 'AO',
                'group' => 'Grupo 2',
                'comment' => 'Medir espessura corneana.',
            ],
            [
                'name' => 'Topografia de Córnea',
                'laterality' => 'AO',
                'group' => 'Grupo 2',
                'comment' => 'Gerar mapa topográfico da córnea.',
            ],
            [
                'name' => 'Tomografia de Coerência Óptica',
                'laterality' => 'AO',
                'group' => 'Grupo 3',
                'comment' => 'OCT de mácula com comparação baseline.',
            ],
            [
                'name' => 'Retinografia Colorida',
                'laterality' => 'AO',
                'group' => 'Grupo 3',
                'comment' => 'Registrar retina para avaliação de lesões.',
            ],
            [
                'name' => 'Biometria Ultrassônica',
                'laterality' => 'AO',
                'group' => 'Grupo 4',
                'comment' => 'Calcular medidas para planejamento cirúrgico.',
            ],
            [
                'name' => 'Angiografia Fluoresceínica',
                'laterality' => 'AO',
                'group' => 'Grupo 5',
                'comment' => 'Avaliar perfusão vascular retiniana.',
            ],
            [
                'name' => 'Exame Clínico Individual',
                'laterality' => 'AO',
                'group' => 'Individual',
                'comment' => 'Exame solicitado individualmente.',
            ],
        ];

        foreach ($exams as $data) {
            Exam::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}


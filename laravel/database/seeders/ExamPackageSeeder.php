<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\ExamPackage;
use Illuminate\Database\Seeder;

class ExamPackageSeeder extends Seeder
{
    /**
     * Seed exam packages with their predefined items.
     */
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Glaucoma Inicial',
                'observations' => 'Executar em até 30 dias.',
                'items' => [
                    [
                        'exam' => 'Campimetria Computadorizada',
                        'sort_order' => 1,
                        'group' => 'Grupo 1',
                        'comment' => 'Priorizar olho dominante.',
                    ],
                    [
                        'exam' => 'Tomografia de Coerência Óptica',
                        'sort_order' => 2,
                        'group' => 'Grupo 3',
                    ],
                    [
                        'exam' => 'Retinografia Colorida',
                        'sort_order' => 3,
                        'group' => 'Grupo 3',
                    ],
                ],
            ],
            [
                'name' => 'Pré-operatório Catarata',
                'observations' => 'Paciente deve estar com midríase.',
                'items' => [
                    [
                        'exam' => 'Biometria Ultrassônica',
                        'sort_order' => 1,
                        'group' => 'Grupo 4',
                    ],
                    [
                        'exam' => 'Paquimetria Ultrassônica',
                        'sort_order' => 2,
                        'group' => 'Grupo 2',
                    ],
                    [
                        'exam' => 'Topografia de Córnea',
                        'sort_order' => 3,
                        'group' => 'Grupo 2',
                    ],
                ],
            ],
            [
                'name' => 'Retina Complexo',
                'observations' => 'Necessário jejum de 4h para contraste.',
                'items' => [
                    [
                        'exam' => 'Angiografia Fluoresceínica',
                        'sort_order' => 1,
                        'group' => 'Grupo 5',
                    ],
                    [
                        'exam' => 'Retinografia Colorida',
                        'sort_order' => 2,
                        'group' => 'Grupo 3',
                    ],
                    [
                        'exam' => 'Tomografia de Coerência Óptica',
                        'sort_order' => 3,
                        'group' => 'Grupo 3',
                    ],
                ],
            ],
        ];

        foreach ($packages as $packageData) {
            $package = ExamPackage::updateOrCreate(
                ['name' => $packageData['name']],
                [
                    'observations' => $packageData['observations'] ?? null,
                ]
            );

            $package->items()->delete();

            foreach ($packageData['items'] as $itemData) {
                $exam = Exam::where('name', $itemData['exam'])->first();

                if (!$exam) {
                    continue;
                }

                $package->items()->create([
                    'exam_id' => $exam->id,
                    'sort_order' => $itemData['sort_order'] ?? 0,
                    'group' => $itemData['group'] ?? $exam->group,
                    'laterality' => $itemData['laterality'] ?? $exam->laterality,
                    'comment' => $itemData['comment'] ?? $exam->comment,
                ]);
            }
        }
    }
}


<?php

namespace App\Services\Exam;

use App\Enums\Exam\LateralityEnum;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;

class ExamPdfService
{
    /**
     * Prepara os exames agrupados pela opção de impressão.
     *
     * @param array $groups
     * @return array
     */
    public function prepareGroupedByPrintOption(array $groups): array
    {
        $allExams = collect($groups)->flatMap(function ($group) {
            return collect($group['exams'])->map(function ($exam) use ($group) {
                $laterality = $exam['laterality'] ?? null;

                if ($laterality && LateralityEnum::tryFrom($laterality)) {
                    $exam['laterality'] = LateralityEnum::from($laterality)->description();
                }
                return [
                    'groupTitle' => $group['title'],
                    'observation' => $group['observation'] ?? '',
                    'printOption' => $exam['printOption'] ?? $group['printOption'] ?? null,
                    'exam' => $exam,
                ];
            });
        });

        // Agrupa por printOption
        $groupedByPrintOption = $allExams->groupBy('printOption')->map(function ($items) {
            // Dentro do printOption, agrupa por observação
            $groupedByObservation = $items->groupBy('observation')->map(function ($obsItems, $observation) {
                return [
                    'observation' => $observation,
                    'exams' => $obsItems->pluck('exam')->all(),
                ];
            })->values()->all();

            return [
                'printOption' => $items->first()['printOption'],
                'groups' => $groupedByObservation,
            ];
        })->values()->all();

        return $groupedByPrintOption;
    }

    /**
     * Gera o PDF a partir da lista de exames.
     *
     * @param Collection $exams
     * @return \Barryvdh\DomPDF\PDF
     */
    public function generatePdf(array $groups)
    {
        $preparedGroups = $this->prepareGroupedByPrintOption($groups);

        $pdf = Pdf::loadView('pdf.exams', [
            'groupedExams' => $preparedGroups,
            'multipleGroups' => count($preparedGroups) > 1,
            'requesterName' => fake('pt_BR')->name(),
            'patientName' => fake('pt_BR')->name(),
            'patientCpf' => fake('pt_BR')->numerify('###########'),
            'doctorName' => fake('pt_BR')->name(),
            'location' => 'São Paulo - SP',
            'patientBirthDate' => fake()->date('d/m/Y'),
            'patientGender' => fake()->randomElement(['Masculino', 'Feminino']),
            'patientPhone' => fake()->numerify('(##) #####-####'),
        ]);

        return $pdf;
    }
}

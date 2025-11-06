<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\ExamPackage;
use App\Models\ExamRequest;
use Illuminate\Database\Seeder;

class ExamRequestSeeder extends Seeder
{
    /**
     * Seed example exam requests combining packages and individual exams.
     */
    public function run(): void
    {
        $packageGlaucoma = ExamPackage::with('items.exam')->where('name', 'Glaucoma Inicial')->first();
        $packageRetina = ExamPackage::with('items.exam')->where('name', 'Retina Complexo')->first();
        $individualExam = Exam::where('name', 'Exame Clínico Individual')->first();
        $campimetria = Exam::where('name', 'Campimetria Computadorizada')->first();

        if ($packageGlaucoma) {
            $request = ExamRequest::create([
                'patient_name' => 'Maria da Silva',
                'patient_document' => '123.456.789-00',
                'doctor_name' => 'Dr. João Oftalmologista',
                'doctor_document' => 'CRM 12345',
                'requested_at' => now()->subDays(2),
                'observations' => 'Paciente relata leve desconforto ocular.',
            ]);

            foreach ($packageGlaucoma->items as $item) {
                $request->items()->create([
                    'exam_id' => $item->exam_id,
                    'exam_package_id' => $packageGlaucoma->id,
                    'exam_package_item_id' => $item->id,
                    'name_snapshot' => $item->exam->name,
                    'laterality' => $item->laterality ?? $item->exam->laterality,
                    'comment' => $item->comment ?? $item->exam->comment,
                    'group' => $item->group ?? $item->exam->group,
                    'package_name_snapshot' => $packageGlaucoma->name,
                ]);
            }

            if ($individualExam) {
                $request->items()->create([
                    'exam_id' => $individualExam->id,
                    'name_snapshot' => $individualExam->name,
                    'laterality' => $individualExam->laterality,
                    'comment' => $individualExam->comment,
                    'group' => $individualExam->group,
                    'package_name_snapshot' => 'Exames avulsos',
                ]);
            }
        }

        if ($packageRetina) {
            $requestMulti = ExamRequest::create([
                'patient_name' => 'José Pereira',
                'patient_document' => '987.654.321-00',
                'doctor_name' => 'Dra. Ana Retina',
                'doctor_document' => 'CRM 67890',
                'requested_at' => now()->subDay(),
                'observations' => 'Verificar necessidade de encaminhar exames para laboratórios distintos.',
            ]);

            foreach ($packageRetina->items as $item) {
                $requestMulti->items()->create([
                    'exam_id' => $item->exam_id,
                    'exam_package_id' => $packageRetina->id,
                    'exam_package_item_id' => $item->id,
                    'name_snapshot' => $item->exam->name,
                    'laterality' => $item->laterality ?? $item->exam->laterality,
                    'comment' => $item->comment ?? $item->exam->comment,
                    'group' => $item->group ?? $item->exam->group,
                    'package_name_snapshot' => $packageRetina->name,
                ]);
            }

            if ($campimetria) {
                $requestMulti->items()->create([
                    'exam_id' => $campimetria->id,
                    'name_snapshot' => $campimetria->name,
                    'laterality' => 'OD',
                    'comment' => 'Repetir apenas no olho direito.',
                    'group' => 'Grupo 1',
                    'package_name_snapshot' => 'Exames avulsos',
                ]);
            }
        }
    }
}


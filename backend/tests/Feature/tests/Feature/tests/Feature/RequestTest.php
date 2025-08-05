<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Doctor;
use App\Models\Exam;
use App\Models\Package;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_request_with_exams()
    {
        $patient = Patient::factory()->create();
        $doctor = Doctor::factory()->create();
        $exams = Exam::factory()->count(3)->create();

        $data = [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'items' => $exams->map(function ($exam) {
                return [
                    'exam_id' => $exam->id,
                    'laterality' => 'OD',
                    'comment' => 'Comentário teste',
                    'group' => 'Grupo 1'
                ];
            })->toArray()
        ];

        $response = $this->postJson('/api/solicitacoes', $data);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'patient_id',
                    'doctor_id',
                    'items' => [
                        '*' => [
                            'id',
                            'exam' => ['id', 'name', 'code'],
                            'laterality',
                            'comment',
                            'group'
                        ]
                    ]
                ]
            ]);
    }

    public function test_create_request_with_package()
    {
        $patient = Patient::factory()->create();
        $doctor = Doctor::factory()->create();
        $package = Package::factory()->create();
        $exams = Exam::factory()->count(2)->create();
        $package->exams()->attach($exams);

        $data = [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'items' => [
                [
                    'package_id' => $package->id,
                    'group' => 'Grupo 2'
                ]
            ]
        ];

        $response = $this->postJson('/api/solicitacoes', $data);

        $response->assertStatus(201)
            ->assertJsonCount(2, 'data.items');
    }

    public function test_generate_pdf()
    {
        $patient = Patient::factory()->create();
        $doctor = Doctor::factory()->create();
        $exams = Exam::factory()->count(2)->create();

        $requestData = [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'items' => $exams->map(function ($exam) {
                return [
                    'exam_id' => $exam->id,
                    'laterality' => 'AO',
                    'comment' => 'Comentário',
                    'group' => 'Grupo 1'
                ];
            })->toArray()
        ];

        $request = $this->postJson('/api/solicitacoes', $requestData);
        $requestId = $request->json('data.id');

        $response = $this->get("/api/solicitacoes/{$requestId}/pdf");

        $response->assertStatus(200)
            ->assertHeader('Content-Type', 'application/pdf');
    }
}
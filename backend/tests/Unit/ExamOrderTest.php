<?php


namespace Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_exam_order()
    {
        $examsData = $this->postJson('/api/exams', [
            'name' => 'Exame de teste',
            'laterality' => 'OD',
            'comment' => 'Exame bom',
            'group' => 'Grupo 1',
        ]);

        $response = $this->postJson('/api/exam-orders', [
            'patient_name' => 'John Doe',
            'doctor_name' => 'Dr Jane Smith',
            'observations' => 'Paciente com dor',
            'exams' => [$examsData->json('id')]
        ]);

        $response->assertStatus(201);
    }
}
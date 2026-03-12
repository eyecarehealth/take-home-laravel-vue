<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Services\ExamService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
class CreateExamOrderTest extends TestCase
{

    use RefreshDatabase;
    // public function test_create_exam_order()
    // {

    //     $exam = Exam::create([
    //         'name' => 'Raio-X',
    //         'laterality' => 'OD',
    //         'comment' => 'Sem comentários',
    //         'group' => 'Individual'
    //     ]);

    //     $response = $this->postJson('/api/exam-orders', [
    //         'patient_name' => 'João Silva',
    //         'doctor_name' => 'Dr. Carlos',
    //         "observations" => "Paciente com dor",
    //         'exams' => [$exam->id]
    //     ]);

    //     $response->assertStatus(201);

    //     $this->assertDatabaseHas('exam_orders', [
    //         'patient_name' => 'João Silva'
    //     ]);
    // }

    // public function test_exam_order_has_exams()
    // {
    //     $exam = Exam::factory()->create();

    //     $response = $this->postJson('/api/exam-orders', [
    //         'patient_name' => 'Maria',
    //         'doctor_name' => 'Dr. Pedro',
    //         'exams' => [$exam->id]
    //     ]);

    //     $orderId = $response->json('id');

    //     $this->assertDatabaseHas('exam_orders_exams', [
    //         'exam_id' => $exam->id
    //     ]);
    // }


    // public function test_patient_name_is_required()
    // {
    //     $response = $this->postJson('/api/exam-orders', [
    //         'doctor_name' => 'Dr. Carlos'
    //     ]);

    //     $response->assertStatus(422);
    // }
}

<?php

namespace Tests\Unit;

use App\Models\Exam;
use App\Models\ExamOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExamOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_exam_order()
    {
        $exam = Exam::factory()->create([
            'group' => 'Grupo 1',
        ]);

        $response = $this->postJson('/api/exam-orders', [
            'patient_name' => 'John Doe',
            'doctor_name' => 'Dr Jane Smith',
            'observations' => 'Paciente com dor',
            'exams' => [$exam->id],
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('patient_name', 'John Doe')
            ->assertJsonPath('doctor_name', 'Dr Jane Smith')
            ->assertJsonCount(1, 'exams');

        $this->assertDatabaseHas('exam_orders', [
            'patient_name' => 'John Doe',
            'doctor_name' => 'Dr Jane Smith',
            'observations' => 'Paciente com dor',
        ]);

        $this->assertDatabaseHas('exam_orders_exams', [
            'exam_id' => $exam->id,
            'group' => 'Grupo 1',
        ]);
    }

    public function test_create_exam_order_requires_patient_name()
    {
        $exam = Exam::factory()->create();

        $response = $this->postJson('/api/exam-orders', [
            'doctor_name' => 'Dr Jane Smith',
            'observations' => 'Paciente com dor',
            'exams' => [$exam->id],
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'patient_name',
            ]);
    }

    public function test_create_exam_order_rejects_nonexistent_exam_ids()
    {
        $response = $this->postJson('/api/exam-orders', [
            'patient_name' => 'John Doe',
            'doctor_name' => 'Dr Jane Smith',
            'observations' => 'Paciente com dor',
            'exams' => [999999],
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'exams.0',
            ]);
    }

    public function test_can_create_exam_order_with_multiple_groups()
    {
        $examA = Exam::factory()->create([
            'name' => 'Exame Grupo 1',
            'group' => 'Grupo 1',
        ]);

        $examB = Exam::factory()->create([
            'name' => 'Exame Grupo 2',
            'group' => 'Grupo 2',
        ]);

        $response = $this->postJson('/api/exam-orders', [
            'patient_name' => 'Maria Silva',
            'doctor_name' => 'Dr Carlos',
            'observations' => 'Pedido com multiplos grupos',
            'exams' => [$examA->id, $examB->id],
        ]);

        $response->assertStatus(201)
            ->assertJsonCount(2, 'exams');

        $groups = collect($response->json('exams'))
            ->pluck('group')
            ->unique()
            ->sort()
            ->values()
            ->all();

        $this->assertSame(['Grupo 1', 'Grupo 2'], $groups);
    }

    public function test_can_generate_exam_order_pdf()
    {
        $exam = Exam::factory()->create([
            'name' => 'Exame PDF',
            'laterality' => 'OD',
            'comment' => 'Comentario PDF',
            'group' => 'Grupo 1',
        ]);

        $order = ExamOrder::create([
            'patient_name' => 'Paciente PDF',
            'doctor_name' => 'Dr PDF',
            'observations' => 'Observacao PDF',
        ]);

        DB::table('exam_orders_exams')->insert([
            'exam_order_id' => $order->id,
            'exam_id' => $exam->id,
            'laterality' => $exam->laterality,
            'group' => $exam->group,
            'comment' => $exam->comment,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->get("/api/exam-orders/{$order->id}/pdf");

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
    }

    public function test_pdf_view_separates_multiple_groups_with_page_breaks()
    {
        $examA = Exam::factory()->make([
            'name' => 'Campo Visual',
            'laterality' => 'OD',
            'group' => 'Grupo 1',
        ]);

        $examB = Exam::factory()->make([
            'name' => 'Retinografia',
            'laterality' => 'AO',
            'group' => 'Grupo 2',
        ]);

        $order = new ExamOrder([
            'patient_name' => 'Paciente Exemplo',
            'doctor_name' => 'Dr Exemplo',
            'observations' => 'Observacao geral',
        ]);

        $html = view('pdf.exam-order', [
            'examOrder' => $order,
            'groups' => collect([$examA, $examB])->groupBy('group'),
        ])->render();

        $this->assertStringContainsString('Paciente: Paciente Exemplo', $html);
        $this->assertStringContainsString('Grupo 1', $html);
        $this->assertStringContainsString('Grupo 2', $html);
        $this->assertStringContainsString('Campo Visual - lateralidade: OD', $html);
        $this->assertStringContainsString('Retinografia - lateralidade: AO', $html);
        $this->assertStringContainsString('page-break-after: always;', $html);
    }
}
<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\ExamPackage;
use App\Models\ExamPackageItem;
use App\Models\ExamRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamRequestApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_exam_request_with_items(): void
    {
        $exam = Exam::factory()->create([
            'group' => 'Grupo 1',
            'comment' => 'Comentário padrão',
        ]);

        $payload = [
            'patient_name' => 'Maria da Silva',
            'doctor_name' => 'Dr. João',
            'requested_at' => now()->toDateTimeString(),
            'items' => [
                [
                    'exam_id' => $exam->id,
                ],
            ],
        ];

        $response = $this->postJson('/api/v1/exam-requests', $payload);

        $response->assertCreated()
            ->assertJsonFragment(['patient_name' => 'Maria da Silva'])
            ->assertJsonCount(1, 'data.items');

        $this->assertDatabaseHas('exam_request_items', [
            'name_snapshot' => $exam->name,
            'exam_id' => $exam->id,
        ]);
    }

    public function test_it_adds_individual_item_to_request(): void
    {
        $request = ExamRequest::factory()->create();
        $exam = Exam::factory()->create(['group' => 'Grupo 2']);

        $response = $this->postJson("/api/v1/exam-requests/{$request->id}/items", [
            'exam_id' => $exam->id,
        ]);

        $response->assertCreated()
            ->assertJsonFragment(['exam_id' => $exam->id]);

        $this->assertDatabaseHas('exam_request_items', [
            'exam_request_id' => $request->id,
            'exam_id' => $exam->id,
        ]);
    }

    public function test_it_adds_package_items_to_request(): void
    {
        $request = ExamRequest::factory()->create();
        $examPackage = ExamPackage::factory()->create(['name' => 'Pacote Glaucoma']);

        $items = ExamPackageItem::factory()
            ->count(2)
            ->for($examPackage, 'package')
            ->create();

        $response = $this->postJson("/api/v1/exam-requests/{$request->id}/packages/{$examPackage->id}");

        $response->assertCreated()
            ->assertJsonCount(2, 'data');

        $this->assertDatabaseHas('exam_request_items', [
            'exam_request_id' => $request->id,
            'exam_package_id' => $examPackage->id,
        ]);
    }

    public function test_it_generates_pdf_for_request(): void
    {
        $request = ExamRequest::factory()->create([
            'patient_name' => 'Paulo Teste',
            'doctor_name' => 'Dra. Ana',
            'requested_at' => now(),
        ]);

        $items = ExamPackageItem::factory()
            ->count(2)
            ->create();

        foreach ($items as $packageItem) {
            $request->items()->create([
                'exam_id' => $packageItem->exam_id,
                'exam_package_id' => $packageItem->exam_package_id,
                'exam_package_item_id' => $packageItem->id,
                'name_snapshot' => $packageItem->exam->name,
                'group' => $packageItem->group ?? $packageItem->exam->group,
                'laterality' => $packageItem->laterality ?? $packageItem->exam->laterality,
                'comment' => $packageItem->comment ?? $packageItem->exam->comment,
                'package_name_snapshot' => $packageItem->package->name,
            ]);
        }

        $response = $this->get("/api/v1/exam-requests/{$request->id}/pdf");

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }
}

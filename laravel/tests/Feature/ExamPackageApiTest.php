<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\ExamPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamPackageApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_package_with_items(): void
    {
        $exams = Exam::factory()->count(2)->create();

        $payload = [
            'name' => 'Pacote Pré-Operatório',
            'observations' => 'Realizar em até 7 dias.',
            'items' => [
                [
                    'exam_id' => $exams[0]->id,
                    'sort_order' => 1,
                    'group' => 'Grupo 1',
                    'laterality' => 'AO',
                ],
                [
                    'exam_id' => $exams[1]->id,
                    'sort_order' => 2,
                    'group' => 'Grupo 2',
                ],
            ],
        ];

        $response = $this->postJson('/api/v1/exam-packages', $payload);

        $response->assertCreated()
            ->assertJsonFragment(['name' => $payload['name']])
            ->assertJsonCount(2, 'data.items');

        $this->assertDatabaseHas('exam_packages', ['name' => $payload['name']]);
        $this->assertDatabaseCount('exam_package_items', 2);
    }

    public function test_it_updates_package_items(): void
    {
        $package = ExamPackage::factory()->create(['name' => 'Pacote Original']);
        $exam = Exam::factory()->create(['group' => 'Grupo 3']);

        $updatePayload = [
            'name' => 'Pacote Revisado',
            'items' => [
                [
                    'exam_id' => $exam->id,
                    'sort_order' => 1,
                    'group' => 'Grupo 3',
                    'laterality' => 'AO',
                    'comment' => 'Realizar urgente',
                ],
            ],
        ];

        $response = $this->putJson("/api/v1/exam-packages/{$package->id}", $updatePayload);

        $response->assertOk()
            ->assertJsonFragment(['name' => 'Pacote Revisado'])
            ->assertJsonCount(1, 'data.items');

        $this->assertDatabaseHas('exam_packages', [
            'id' => $package->id,
            'name' => 'Pacote Revisado',
        ]);

        $this->assertDatabaseHas('exam_package_items', [
            'exam_package_id' => $package->id,
            'exam_id' => $exam->id,
            'comment' => 'Realizar urgente',
        ]);
    }

    public function test_it_deletes_package(): void
    {
        $package = ExamPackage::factory()->create();

        $response = $this->deleteJson("/api/v1/exam-packages/{$package->id}");

        $response->assertNoContent();

        $this->assertDatabaseMissing('exam_packages', ['id' => $package->id]);
    }
}


<?php

namespace Tests\Unit;

use App\Models\Exam;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_exam()
    {
        $response = $this->postJson('/api/exams', [
            'name' => 'Exame de teste',
            'laterality' => 'OD',
            'comment' => 'Exame bom',
            'group' => 'Grupo 1',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'name',
                'laterality',
                'comment',
                'group',
                'created_at',
                'updated_at',
                'id',
            ]);

        $this->assertDatabaseHas('exams', [
            'name' => 'Exame de teste',
            'laterality' => 'OD',
            'comment' => 'Exame bom',
            'group' => 'Grupo 1',
        ]);
    }

    public function test_can_list_exams()
    {
        Exam::factory()->count(2)->create();

        $response = $this->getJson('/api/exams');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
            ]);

        $this->assertCount(2, $response->json('data'));
    }

    public function test_can_update_exam()
    {
        $exam = Exam::factory()->create([
            'name' => 'Exame antigo',
            'laterality' => 'OD',
            'comment' => 'Comentario antigo',
            'group' => 'Grupo 1',
        ]);

        $response = $this->putJson("/api/exams/{$exam->id}", [
            'id' => $exam->id,
            'name' => 'Exame atualizado',
            'laterality' => 'OE',
            'comment' => 'Comentario atualizado',
            'group' => 'Grupo 2',
        ]);

        $response->assertOk()
            ->assertJsonPath('id', $exam->id)
            ->assertJsonPath('name', 'Exame atualizado')
            ->assertJsonPath('laterality', 'OE')
            ->assertJsonPath('comment', 'Comentario atualizado')
            ->assertJsonPath('group', 'Grupo 2');

        $this->assertDatabaseHas('exams', [
            'id' => $exam->id,
            'name' => 'Exame atualizado',
            'laterality' => 'OE',
            'comment' => 'Comentario atualizado',
            'group' => 'Grupo 2',
        ]);
    }

    public function test_can_delete_exam()
    {
        $exam = Exam::factory()->create();

        $response = $this->deleteJson("/api/exams/{$exam->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('exams', [
            'id' => $exam->id,
        ]);
    }

    public function test_create_exam_requires_required_fields()
    {
        $response = $this->postJson('/api/exams', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'name',
                'comment',
                'group',
            ]);
    }

    public function test_create_exam_rejects_invalid_enums()
    {
        $response = $this->postJson('/api/exams', [
            'name' => 'Exame invalido',
            'laterality' => 'XX',
            'comment' => 'Comentario',
            'group' => 'Grupo 9',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'laterality',
                'group',
            ]);
    }
}

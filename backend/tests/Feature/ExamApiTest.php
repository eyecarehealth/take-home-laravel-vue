<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Exam;

class ExamApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_list_of_exams()
    {
        // Create test exams
        Exam::factory()->count(3)->create();

        $response = $this->getJson('/api/exams');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     '*' => [
                         'id',
                         'name',
                         'laterality',
                         'comment',
                         'group',
                         'created_at',
                         'updated_at'
                     ]
                 ]);
    }

    public function test_can_create_exam()
    {
        $examData = [
            'name' => 'Fundoscopia',
            'laterality' => 'AO',
            'comment' => 'Exame do fundo do olho',
            'group' => 'Individual'
        ];

        $response = $this->postJson('/api/exams', $examData);

        $response->assertStatus(201)
                 ->assertJsonFragment($examData);

        $this->assertDatabaseHas('exams', $examData);
    }

    public function test_can_show_exam()
    {
        $exam = Exam::factory()->create();

        $response = $this->getJson("/api/exams/{$exam->id}");

        $response->assertStatus(200)
                 ->assertJsonFragment([
                     'id' => $exam->id,
                     'name' => $exam->name,
                     'laterality' => $exam->laterality,
                     'comment' => $exam->comment,
                     'group' => $exam->group
                 ]);
    }

    public function test_can_update_exam()
    {
        $exam = Exam::factory()->create();
        
        $updateData = [
            'name' => 'Updated Exam',
            'laterality' => 'OD',
            'comment' => 'Updated comment',
            'group' => 'Grupo 1'
        ];

        $response = $this->putJson("/api/exams/{$exam->id}", $updateData);

        $response->assertStatus(200)
                 ->assertJsonFragment($updateData);

        $this->assertDatabaseHas('exams', array_merge(['id' => $exam->id], $updateData));
    }

    public function test_can_delete_exam()
    {
        $exam = Exam::factory()->create();

        $response = $this->deleteJson("/api/exams/{$exam->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('exams', ['id' => $exam->id]);
    }

    public function test_exam_validation_required_fields()
    {
        $response = $this->postJson('/api/exams', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['name', 'comment', 'group']);
    }

    public function test_exam_validation_laterality_enum()
    {
        $examData = [
            'name' => 'Test Exam',
            'laterality' => 'INVALID',
            'comment' => 'Test comment',
            'group' => 'Individual'
        ];

        $response = $this->postJson('/api/exams', $examData);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['laterality']);
    }

    public function test_exam_validation_group_enum()
    {
        $examData = [
            'name' => 'Test Exam',
            'laterality' => 'AO',
            'comment' => 'Test comment',
            'group' => 'Invalid Group'
        ];

        $response = $this->postJson('/api/exams', $examData);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['group']);
    }
}
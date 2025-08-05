<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Exam;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ExamTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_exams_list()
    {
        Exam::factory()->count(5)->create();

        $response = $this->getJson('/api/exams');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data');
    }

    public function test_create_exam()
    {
        $data = [
            'name' => 'Novo Exame',
            'code' => 'NOVO001',
            'description' => 'Descrição do novo exame'
        ];

        $response = $this->postJson('/api/exames', $data);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'name' => 'Novo Exame',
                    'code' => 'NOVO001'
                ]
            ]);
    }

    public function test_update_exam()
    {
        $exam = Exam::factory()->create();

        $data = [
            'name' => 'Exame Atualizado',
            'code' => 'ATUAL001'
        ];

        $response = $this->putJson("/api/exames/{$exam->id}", $data);

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'name' => 'Exame Atualizado',
                    'code' => 'ATUAL001'
                ]
            ]);
    }

    public function test_delete_exam()
    {
        $exam = Exam::factory()->create();

        $response = $this->deleteJson("/api/exames/{$exam->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('exams', ['id' => $exam->id]);
    }
}
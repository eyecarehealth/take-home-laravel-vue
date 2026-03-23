<?php

namespace Tests\Feature;

use App\Models\Exam;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamApiTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = false;

    public function test_it_can_list_all_exams()
    {
        Exam::create([
            'name' => 'Exame de Teste',
            'laterality' => 'AO',
            'comment' => 'Comentário de teste',
            'group' => 'Grupo 1'
        ]);

        $response = $this->getJson('/api/exames');

        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Exame de Teste']);
    }

    public function test_it_can_create_a_new_exam()
    {
        $payload = [
            'name' => 'Novo Exame Via API',
            'laterality' => 'OD',
            'comment' => 'Criado pelo teste',
            'group' => 'Grupo 2'
        ];

        $response = $this->postJson('/api/exames', $payload);
        $response->assertStatus(201);

        $this->assertDatabaseHas('exams', [
            'name' => 'Novo Exame Via API'
        ]);
    }
}

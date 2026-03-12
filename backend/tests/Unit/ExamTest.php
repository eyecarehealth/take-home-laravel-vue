<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ExamTest extends TestCase
{
    // use RefreshDatabase;

    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
    // testando as acoes principais do teste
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
    }

    public function test_can_list_exams()
    {
        $response = $this->getJson('/api/exams');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                     ],
                 ]);
    }
}

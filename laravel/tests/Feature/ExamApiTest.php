<?php

namespace Tests\Feature;

use App\Models\Exam;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_exams(): void
    {
        $exams = Exam::factory()->count(2)->create();

        $response = $this->getJson('/api/v1/exams');

        $response->assertOk()
            ->assertJsonFragment(['name' => $exams[0]->name])
            ->assertJsonFragment(['name' => $exams[1]->name]);
    }

    public function test_it_creates_an_exam(): void
    {
        $payload = [
            'name' => 'Angiografia Fluoresceínica',
            'laterality' => 'AO',
            'comment' => 'Avaliar perfusão retiniana.',
            'group' => 'Grupo 5',
        ];

        $response = $this->postJson('/api/v1/exams', $payload);

        $response->assertCreated()
            ->assertJsonFragment(['name' => $payload['name']]);

        $this->assertDatabaseHas('exams', ['name' => $payload['name']]);
    }

    public function test_it_updates_an_exam(): void
    {
        $exam = Exam::factory()->create([
            'name' => 'Exame Original',
            'group' => 'Grupo 1',
        ]);

        $response = $this->putJson("/api/v1/exams/{$exam->id}", [
            'name' => 'Exame Atualizado',
            'group' => 'Grupo 2',
        ]);

        $response->assertOk()
            ->assertJsonFragment(['name' => 'Exame Atualizado']);

        $this->assertDatabaseHas('exams', [
            'id' => $exam->id,
            'name' => 'Exame Atualizado',
            'group' => 'Grupo 2',
        ]);
    }

    public function test_it_deletes_an_exam(): void
    {
        $exam = Exam::factory()->create();

        $response = $this->deleteJson("/api/v1/exams/{$exam->id}");

        $response->assertNoContent();

        $this->assertDatabaseMissing('exams', ['id' => $exam->id]);
    }
}


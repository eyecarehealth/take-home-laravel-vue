<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamTest extends TestCase
{
    use RefreshDatabase;

    public function test_should_create_an_exam(): void
    {
        $payload = [
            'name' => 'Exame de Vista',
            'laterality' => 'OD',
            'comment' => 'Exame do olho direito'
        ];

        $response = $this->postJson('api/exams', $payload);

        $response->assertCreated()
            ->assertJsonFragment([
                'name' => 'Exame de Vista',
                'laterality' => 'OD',
                'comment' => 'Exame do olho direito',
            ]);

        $this->assertDatabaseHas('exams', $payload);
    }

    public function test_should_fail_to_create_without_name()
    {
        $payload = [
            'laterality' => 'OD',
            'comment' => 'Exame do olho direito'
        ];

        $response = $this->postJson('api/exams', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }

    public function test_should_fail_to_create_without_comment()
    {
        $payload = [
            'name' => 'Exame de Vista',
            'laterality' => 'OD',
        ];

        $response = $this->postJson('api/exams', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['comment']);
    }
}

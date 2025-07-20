<?php

namespace Tests\Feature;

use App\Models\Exam;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_should_fail_to_create_a_package_without_name(): void
    {
        $exam = Exam::factory()->create()->id;

        $payload = [
            'observations' => 'Exames importantes',
            'exam_ids' => [$exam]
        ];

        $response = $this->postJson('api/packages', $payload);
        
        $response->assertStatus(422)->assertJsonValidationErrorFor('name');
    }

    public function test_should_create_a_package(): void
    {
        $payload = [
            'name' => 'Pacote de Exames',
            'observations' => 'Exames importantes',
        ];

        $response = $this->postJson('api/packages', $payload);

        $response->assertCreated()
            ->assertJsonFragment([
                'name' => 'Pacote de Exames',
                'observations' => 'Exames importantes',
            ]);

        $this->assertDatabaseHas('packages', [
            'name' => 'Pacote de Exames',
            'observations' => 'Exames importantes',
        ]);
    }

    public function test_should_create_a_package_with_exams(): void
    {
        $exams = Exam::factory()
            ->count(2)
            ->create()
            ->pluck('id')
            ->toArray();

        $payload = [
            'name' => 'Pacote de Exames',
            'observations' => 'Exames importantes',
            'exam_ids' => $exams
        ];

        $response = $this->postJson('api/packages', $payload);

        $response->assertCreated()
            ->assertJsonFragment([
                'name' => 'Pacote de Exames',
                'observations' => 'Exames importantes',
            ]);

        $this->assertDatabaseHas('packages', [
            'name' => 'Pacote de Exames',
            'observations' => 'Exames importantes',
        ]);

        foreach ($exams as $examId) {
            $this->assertDatabaseHas('exam_package', [
                'exam_id' => $examId
            ]);
        }
    }

    public function test_should_fail_to_create_a_package_with_nonexistent_exam(): void
    {
        $exam = 9999;

        $payload = [
            'name' => 'Pacote de Exames',
            'observations' => 'Exames importantes',
            'exam_ids' => [$exam]
        ];

        $response = $this->postJson('api/packages', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrorFor('exam_ids.0');
    }
}

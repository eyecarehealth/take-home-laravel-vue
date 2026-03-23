<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PDFGeneratorApiTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = false;

    public function test_it_can_generate_a_pdf_from_exam_data()
    {
        $payload = [
            'exams' => [
                [
                    'name' => 'Exame de Sangue Completo',
                    'laterality' => null,
                    'comment' => 'Jejum de 8 horas.',
                    'group' => 'Grupo 1',
                ],
                [
                    'name' => 'Acuidade Visual',
                    'laterality' => 'AO',
                    'comment' => 'Trazer óculos, se usar.',
                    'group' => 'Grupo 2',
                ],
            ],
        ];

        $response = $this->postJson('/api/gerar-pdf', $payload);

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
        $response->assertHeader('Content-Disposition', 'attachment; filename=solicitacao.pdf');
    }

    public function test_it_returns_validation_error_if_exams_array_is_empty()
    {
        $payload = [
            'exams' => [],
        ];

        $response = $this->postJson('/api/gerar-pdf', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('exams');
    }
}

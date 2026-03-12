<?php

namespace Tests\Unit;

use App\Models\Exam;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\TestCase;

class PackageTest extends TestCase
{
    // use RefreshDatabase;

    public function test_example(): void
    {
        $this->assertTrue(true);
    }

    public function test_can_create_package()
    {
        $exams = Exam::factory()->count(3)->create();

        $response = $this->postJson('/api/packages', [
            'name' => 'Pacote de teste',
            'observations' => 'Observações do pacote de teste',
            'exams' => $exams->pluck('id')->toArray()
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'id',
                'name',
                'observations',
                'created_at',
                'updated_at',
                'exams' => [
                    '*' => [
                        'id',
                        'name',
                        'laterality',
                        'comment',
                        'group',
                        'created_at',
                        'updated_at'
                    ]
                ]
            ]);
    }

    public function test_can_list_packages()
    {
        $response = $this->getJson('/api/packages');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'observations',
                        'created_at',
                        'updated_at',
                        'exams' => [
                            '*' => [
                                'id',
                                'name',
                                'laterality',
                                'comment',
                                'group',
                                'created_at',
                                'updated_at'
                            ]
                        ]
                    ]
                ]
            ]);
            
            }
}

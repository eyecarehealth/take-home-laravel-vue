<?php

namespace Tests\Unit;

use App\Models\Exam;
use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_package()
    {
        $exams = Exam::factory()->count(3)->create();

        $response = $this->postJson('/api/packages', [
            'name' => 'Pacote de teste',
            'observations' => 'Observações do pacote de teste',
            'exams' => $exams->pluck('id')->toArray(),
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
                        'updated_at',
                    ],
                ],
            ]);
    }

    public function test_can_list_packages()
    {
        Package::create([
            'name' => 'Pacote A',
            'observations' => 'Observacao A',
        ]);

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
                                'updated_at',
                            ],
                        ],
                    ],
                ],
            ]);

    }

    public function test_can_delete_package()
    {
        $package = Package::create([
            'name' => 'Pacote para excluir',
            'observations' => 'Observacao',
        ]);

        $response = $this->deleteJson("/api/packages/{$package->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('packages', [
            'id' => $package->id,
        ]);
    }

    public function test_create_package_requires_name()
    {
        $response = $this->postJson('/api/packages', [
            'observations' => 'Sem nome',
            'exams' => [],
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'name',
            ]);
    }

    public function test_create_package_rejects_nonexistent_exam_ids()
    {
        $response = $this->postJson('/api/packages', [
            'name' => 'Pacote invalido',
            'observations' => 'Observacao',
            'exams' => [999999],
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'exams.0',
            ]);
    }
}

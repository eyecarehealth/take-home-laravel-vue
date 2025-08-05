<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Exam;
use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_packages_list()
    {
        Package::factory()->count(3)->create();

        $response = $this->getJson('/api/packages');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_create_package()
    {
        $exams = Exam::factory()->count(2)->create();

        $data = [
            'name' => 'Novo Pacote',
            'observations' => 'Observações do novo pacote',
            'exams' => $exams->pluck('id')->toArray()
        ];

        $response = $this->postJson('/api/pacotes', $data);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'name' => 'Novo Pacote',
                    'observations' => 'Observações do novo pacote',
                    'exams' => [
                        ['id' => $exams[0]->id],
                        ['id' => $exams[1]->id]
                    ]
                ]
            ]);
    }

    public function test_update_package()
    {
        $package = Package::factory()->create();
        $exams = Exam::factory()->count(3)->create();

        $data = [
            'name' => 'Pacote Atualizado',
            'observations' => 'Novas observações',
            'exams' => $exams->pluck('id')->toArray()
        ];

        $response = $this->putJson("/api/pacotes/{$package->id}", $data);

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'name' => 'Pacote Atualizado',
                    'observations' => 'Novas observações',
                    'exams' => [
                        ['id' => $exams[0]->id],
                        ['id' => $exams[1]->id],
                        ['id' => $exams[2]->id]
                    ]
                ]
            ]);
    }

    public function test_delete_package()
    {
        $package = Package::factory()->create();

        $response = $this->deleteJson("/api/pacotes/{$package->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('packages', ['id' => $package->id]);
    }
}
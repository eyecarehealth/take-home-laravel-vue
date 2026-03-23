<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageApiTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = false;

    public function test_it_can_list_all_packages()
    {
        Package::create([
            'name' => 'Pacote Checkup',
            'observations' => 'Observações do checkup'
        ]);

        $response = $this->getJson('/api/pacotes');

        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Pacote Checkup']);
    }

    public function test_it_can_create_a_new_package_with_exams()
    {
        $exam1 = Exam::create(['name' => 'Exame de Sangue', 'group' => 'Grupo 1', 'comment' => 'c']);
        $exam2 = Exam::create(['name' => 'Raio-X', 'group' => 'Grupo 2', 'comment' => 'c']);

        $payload = [
            'name' => 'Pacote Cirúrgico',
            'observations' => 'Jejum de 8 horas',
            'exams' => [$exam1->id, $exam2->id]
        ];

        $response = $this->postJson('/api/pacotes', $payload);

        $response->assertSuccessful();

        $this->assertDatabaseHas('packages', [
            'name' => 'Pacote Cirúrgico'
        ]);

        $this->assertDatabaseCount('exam_package', 2);
    }
}

<?php

namespace Tests\Unit;

use App\Models\Exam;
use App\Models\ExamPackage;
use App\Models\ExamPackageItem;
use App\Models\ExamRequest;
use App\Services\ExamRequest\ExamRequestPrintService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamRequestPrintServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_groups_items_by_group_and_package(): void
    {
        $service = $this->app->make(ExamRequestPrintService::class);

        $examGroup1A = Exam::factory()->create(['group' => 'Grupo 1', 'comment' => 'Comentário A']);
        $examGroup1B = Exam::factory()->create(['group' => 'Grupo 1', 'comment' => 'Comentário B']);
        $examGroup2 = Exam::factory()->create(['group' => 'Grupo 2', 'comment' => 'Comentário C']);

        $package = ExamPackage::factory()->create(['name' => 'Pacote Glaucoma']);

        $packageItemA = ExamPackageItem::factory()
            ->for($package, 'package')
            ->for($examGroup1A, 'exam')
            ->create(['sort_order' => 1]);

        $packageItemB = ExamPackageItem::factory()
            ->for($package, 'package')
            ->for($examGroup2, 'exam')
            ->create(['sort_order' => 2]);

        $examRequest = ExamRequest::factory()->create([
            'patient_name' => 'Paciente Teste',
            'doctor_name' => 'Dr. Oftalmo',
            'requested_at' => now(),
        ]);

        $examRequest->items()->createMany([
            [
                'exam_id' => $packageItemA->exam_id,
                'exam_package_id' => $package->id,
                'exam_package_item_id' => $packageItemA->id,
                'name_snapshot' => $packageItemA->exam->name,
                'group' => 'Grupo 1',
                'laterality' => $packageItemA->laterality ?? $packageItemA->exam->laterality,
                'comment' => $packageItemA->comment ?? $packageItemA->exam->comment,
                'package_name_snapshot' => $package->name,
            ],
            [
                'exam_id' => $packageItemB->exam_id,
                'exam_package_id' => $package->id,
                'exam_package_item_id' => $packageItemB->id,
                'name_snapshot' => $packageItemB->exam->name,
                'group' => 'Grupo 2',
                'laterality' => $packageItemB->laterality ?? $packageItemB->exam->laterality,
                'comment' => $packageItemB->comment ?? $packageItemB->exam->comment,
                'package_name_snapshot' => $package->name,
            ],
            [
                'exam_id' => $examGroup1B->id,
                'name_snapshot' => $examGroup1B->name,
                'group' => 'Grupo 1',
                'laterality' => $examGroup1B->laterality,
                'comment' => $examGroup1B->comment,
                'package_name_snapshot' => 'Exames avulsos',
            ],
        ]);

        $printable = $service->buildPrintableData($examRequest->fresh());
        $payload = $printable->toArray();

        $this->assertCount(2, $payload['groups']);
        $this->assertEquals('Grupo 1', $payload['groups'][0]['group']);
        $this->assertEquals('Grupo 2', $payload['groups'][1]['group']);

        $group1Packages = $payload['groups'][0]['packages'];
        $this->assertCount(2, $group1Packages);

        $packageNames = array_column($group1Packages, 'name');
        $this->assertEqualsCanonicalizing(['Pacote Glaucoma', 'Exames avulsos'], $packageNames);

        $avulsosPackage = collect($group1Packages)->firstWhere('name', 'Exames avulsos');
        $this->assertNotNull($avulsosPackage);
        $this->assertCount(1, $avulsosPackage['items']);
        $this->assertEquals($examGroup1B->name, $avulsosPackage['items'][0]['name']);

        $group2Packages = $payload['groups'][1]['packages'];
        $this->assertCount(1, $group2Packages);
        $this->assertEquals('Pacote Glaucoma', $group2Packages[0]['name']);
        $this->assertCount(1, $group2Packages[0]['items']);
        $this->assertEquals($packageItemB->exam->name, $group2Packages[0]['items'][0]['name']);
    }
}

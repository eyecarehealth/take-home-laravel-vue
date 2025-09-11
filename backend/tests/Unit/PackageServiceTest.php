<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\PackageService;
use App\Repositories\PackageRepositoryInterface;
use App\Models\Package;
use App\Models\Exam;
use Mockery;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PackageServiceTest extends TestCase
{
    protected $packageRepository;
    protected $packageService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->packageRepository = Mockery::mock(PackageRepositoryInterface::class);
        $this->packageService = new PackageService($this->packageRepository);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_get_all_packages_returns_collection()
    {
        $expectedPackages = collect([
            new Package(['name' => 'Pacote 1']),
            new Package(['name' => 'Pacote 2'])
        ]);

        $this->packageRepository
            ->shouldReceive('getAll')
            ->once()
            ->andReturn($expectedPackages);

        $result = $this->packageService->getAllPackages();

        $this->assertEquals($expectedPackages, $result);
    }

    public function test_create_package_without_exams()
    {
        $packageData = [
            'name' => 'Novo Pacote',
            'observations' => 'Observações do pacote'
        ];

        $expectedPackage = Mockery::mock(Package::class);
        $examsRelation = Mockery::mock(BelongsToMany::class);

        $this->packageRepository
            ->shouldReceive('create')
            ->once()
            ->with($packageData)
            ->andReturn($expectedPackage);

        $expectedPackage
            ->shouldReceive('exams')
            ->never();

        $expectedPackage
            ->shouldReceive('load')
            ->once()
            ->with('exams')
            ->andReturnSelf();

        $result = $this->packageService->createPackage($packageData);

        $this->assertEquals($expectedPackage, $result);
    }

    public function test_create_package_with_exams()
    {
        $packageData = [
            'name' => 'Novo Pacote',
            'observations' => 'Observações do pacote',
            'exam_ids' => [1, 2, 3]
        ];

        $expectedPackage = Mockery::mock(Package::class);
        $examsRelation = Mockery::mock(BelongsToMany::class);

        $this->packageRepository
            ->shouldReceive('create')
            ->once()
            ->with($packageData)
            ->andReturn($expectedPackage);

        $expectedPackage
            ->shouldReceive('exams')
            ->once()
            ->andReturn($examsRelation);

        $examsRelation
            ->shouldReceive('sync')
            ->once()
            ->with([1, 2, 3]);

        $expectedPackage
            ->shouldReceive('load')
            ->once()
            ->with('exams')
            ->andReturnSelf();

        $result = $this->packageService->createPackage($packageData);

        $this->assertEquals($expectedPackage, $result);
    }

    public function test_update_package()
    {
        $packageId = 1;
        $updateData = [
            'name' => 'Pacote Atualizado',
            'exam_ids' => [4, 5, 6]
        ];

        $expectedPackage = Mockery::mock(Package::class);
        $examsRelation = Mockery::mock(BelongsToMany::class);

        $this->packageRepository
            ->shouldReceive('update')
            ->once()
            ->with($packageId, $updateData)
            ->andReturn($expectedPackage);

        $expectedPackage
            ->shouldReceive('exams')
            ->once()
            ->andReturn($examsRelation);

        $examsRelation
            ->shouldReceive('sync')
            ->once()
            ->with([4, 5, 6]);

        $expectedPackage
            ->shouldReceive('load')
            ->once()
            ->with('exams')
            ->andReturnSelf();

        $result = $this->packageService->updatePackage($packageId, $updateData);

        $this->assertEquals($expectedPackage, $result);
    }

    public function test_delete_package()
    {
        $packageId = 1;

        $this->packageRepository
            ->shouldReceive('delete')
            ->once()
            ->with($packageId)
            ->andReturn(true);

        $result = $this->packageService->deletePackage($packageId);

        $this->assertTrue($result);
    }

    public function test_find_package()
    {
        $packageId = 1;
        $expectedPackage = new Package(['name' => 'Pacote Encontrado']);

        $this->packageRepository
            ->shouldReceive('findById')
            ->once()
            ->with($packageId)
            ->andReturn($expectedPackage);

        $result = $this->packageService->findPackage($packageId);

        $this->assertEquals($expectedPackage, $result);
    }

    public function test_get_package_with_exams()
    {
        $packageId = 1;
        $expectedPackage = new Package(['name' => 'Pacote com Exames']);

        $this->packageRepository
            ->shouldReceive('getWithExams')
            ->once()
            ->with($packageId)
            ->andReturn($expectedPackage);

        $result = $this->packageService->getPackageWithExams($packageId);

        $this->assertEquals($expectedPackage, $result);
    }
}
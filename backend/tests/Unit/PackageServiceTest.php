<?php

namespace Tests\Unit;

use App\Models\Package;
use App\Repositories\Contracts\IPackageRepository;
use App\Services\PackageService;
use App\UnitOfWork\UnitOfWork;
use Mockery;
use PHPUnit\Framework\TestCase;

class PackageServiceTest extends TestCase
{
    private $service;
    private $repositoryMock;
    private $uowMock;

    protected function setUp(): void
    {
        parent::setUp();

        $this->uowMock = Mockery::mock(UnitOfWork::class);
        $this->repositoryMock = Mockery::mock(IPackageRepository::class);
        $this->service = new PackageService($this->repositoryMock,  $this->uowMock);
    }

    public function test_should_return_all_packages()
    {
        $data = [
            new Package(['name' => 'Pacote 1']),
            new Package(['name' => 'Pacote 2'])
        ];

        $this->repositoryMock
            ->shouldReceive('getAllWithExems')
            ->once()
            ->andReturn($data);

        $result = $this->service->getAll();

        $this->assertCount(2, $result);
        $this->assertEquals('Pacote 1', $result[0]->name);
    }

    public function test_should_create_package()
    {
        $input = [
            'name' => 'Pacote X',
            'observations' => 'Obs'
        ];

        $package = new Package($input);

        $this->repositoryMock
            ->shouldReceive('create')
            ->once()
            ->with($input)
            ->andReturn($package);

        $this->uowMock
            ->shouldReceive('commit')
            ->once();

        $result = $this->service->create($input);

        $this->assertEquals('Pacote X', $result->name);
    }
}

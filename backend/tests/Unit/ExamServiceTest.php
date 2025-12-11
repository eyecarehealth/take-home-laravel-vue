<?php

namespace Tests\Unit;

use App\Models\Exam;
use App\Repositories\Contracts\IExamRepository;
use App\Services\ExamService;
use App\UnitOfWork\UnitOfWork;
use Mockery;
use PHPUnit\Framework\TestCase;

class ExamServiceTest extends TestCase
{
    private $service;
    private $repositoryMock;
    private $uowMock;


    protected function setUp(): void
    {
        parent::setUp();
        $this->repositoryMock = Mockery::mock(IExamRepository::class);
        $this->uowMock = Mockery::mock(UnitOfWork::class);

        $this->service = new ExamService($this->repositoryMock, $this->uowMock);
    }

    public function test_should_return_all_exams()
    {
        $data = [
            new Exam(['name' => 'Teste 1']),
            new Exam(['name' => 'Teste 2'])
        ];

        $this->repositoryMock
            ->shouldReceive('all')
            ->once()
            ->andReturn($data);

        $result = $this->service->getAll();

        $this->assertCount(2, $result);
        $this->assertEquals('Teste 1', $result[0]->name);
    }

    public function test_should_create_exam()
    {
        $input = [
            'name' => 'Exame A',
            'comment' => 'Obs',
            'group' => 'Grupo 1'
        ];

        $examCreated = new Exam($input);

        $this->repositoryMock
            ->shouldReceive('create')
            ->once()
            ->with($input)
            ->andReturn($examCreated);

        $this->uowMock
            ->shouldReceive('commit')
            ->once();

        $result = $this->service->create($input);

        $this->assertEquals('Exame A', $result->name);
    }
}

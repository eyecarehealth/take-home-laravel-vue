<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\ExamService;
use App\Repositories\ExamRepositoryInterface;
use App\Models\Exam;
use Mockery;

class ExamServiceTest extends TestCase
{
    protected $examRepository;
    protected $examService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->examRepository = Mockery::mock(ExamRepositoryInterface::class);
        $this->examService = new ExamService($this->examRepository);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_get_all_exams_returns_collection()
    {
        $expectedExams = collect([
            new Exam(['name' => 'Teste 1']),
            new Exam(['name' => 'Teste 2'])
        ]);

        $this->examRepository
            ->shouldReceive('getAll')
            ->once()
            ->andReturn($expectedExams);

        $result = $this->examService->getAllExams();

        $this->assertEquals($expectedExams, $result);
    }

    public function test_create_exam_returns_exam_model()
    {
        $examData = [
            'name' => 'Novo Exame',
            'comment' => 'Comentário do exame',
            'group' => 'Grupo 1',
            'laterality' => 'OD'
        ];

        $expectedExam = new Exam($examData);

        $this->examRepository
            ->shouldReceive('create')
            ->once()
            ->with($examData)
            ->andReturn($expectedExam);

        $result = $this->examService->createExam($examData);

        $this->assertEquals($expectedExam, $result);
    }

    public function test_update_exam_returns_updated_exam()
    {
        $examId = 1;
        $updateData = [
            'name' => 'Exame Atualizado',
            'comment' => 'Comentário atualizado'
        ];

        $expectedExam = new Exam($updateData);

        $this->examRepository
            ->shouldReceive('update')
            ->once()
            ->with($examId, $updateData)
            ->andReturn($expectedExam);

        $result = $this->examService->updateExam($examId, $updateData);

        $this->assertEquals($expectedExam, $result);
    }

    public function test_delete_exam_returns_boolean()
    {
        $examId = 1;

        $this->examRepository
            ->shouldReceive('delete')
            ->once()
            ->with($examId)
            ->andReturn(true);

        $result = $this->examService->deleteExam($examId);

        $this->assertTrue($result);
    }

    public function test_find_exam_by_id()
    {
        $examId = 1;
        $expectedExam = new Exam(['name' => 'Exame Encontrado']);

        $this->examRepository
            ->shouldReceive('findById')
            ->once()
            ->with($examId)
            ->andReturn($expectedExam);

        $result = $this->examService->findExam($examId);

        $this->assertEquals($expectedExam, $result);
    }

    public function test_get_exams_by_group()
    {
        $group = 'Grupo 1';
        $expectedExams = collect([
            new Exam(['name' => 'Exame Grupo 1']),
        ]);

        $this->examRepository
            ->shouldReceive('getByGroup')
            ->once()
            ->with($group)
            ->andReturn($expectedExams);

        $result = $this->examService->getExamsByGroup($group);

        $this->assertEquals($expectedExams, $result);
    }

    public function test_get_exams_by_ids()
    {
        $ids = [1, 2, 3];
        $expectedExams = collect([
            new Exam(['name' => 'Exame 1']),
            new Exam(['name' => 'Exame 2']),
            new Exam(['name' => 'Exame 3'])
        ]);

        $this->examRepository
            ->shouldReceive('getByIds')
            ->once()
            ->with($ids)
            ->andReturn($expectedExams);

        $result = $this->examService->getExamsByIds($ids);

        $this->assertEquals($expectedExams, $result);
    }
}
<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\Exam;
use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ExamTest extends TestCase
{
    use RefreshDatabase;

    public function test_exam_can_be_created_with_required_fields()
    {
        $examData = [
            'name' => 'Fundoscopia',
            'laterality' => 'AO',
            'comment' => 'Exame do fundo do olho',
            'group' => 'Individual'
        ];

        $exam = new Exam($examData);

        $this->assertEquals('Fundoscopia', $exam->name);
        $this->assertEquals('AO', $exam->laterality);
        $this->assertEquals('Exame do fundo do olho', $exam->comment);
        $this->assertEquals('Individual', $exam->group);
    }

    public function test_exam_laterality_can_be_null()
    {
        $examData = [
            'name' => 'Teste',
            'laterality' => null,
            'comment' => 'Comentário',
            'group' => 'Grupo 1'
        ];

        $exam = new Exam($examData);
        
        $this->assertNull($exam->laterality);
    }

    public function test_exam_belongs_to_many_packages()
    {
        $exam = new Exam();
        
        $this->assertInstanceOf(
            \Illuminate\Database\Eloquent\Relations\BelongsToMany::class,
            $exam->packages()
        );
    }

    public function test_exam_fillable_attributes()
    {
        $exam = new Exam();
        
        $expected = ['name', 'laterality', 'comment', 'group'];
        
        $this->assertEquals($expected, $exam->getFillable());
    }

    public function test_exam_casts()
    {
        $exam = new Exam();
        
        $expected = [
            'laterality' => 'string',
            'group' => 'string'
        ];
        
        $this->assertEquals($expected, $exam->getCasts());
    }
}
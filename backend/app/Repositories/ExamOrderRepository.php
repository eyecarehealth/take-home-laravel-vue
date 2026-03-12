<?php

namespace App\Repositories;

use App\Models\ExamOrder;

class ExamOrderRepository
{
    public function paginate($pag)
    {
        return ExamOrder::orderBy('id','desc')->paginate($pag);
    }

    public function create(array $data)
    {
        return ExamOrder::create($data);
    }

    public function syncExams(ExamOrder $examOrder, array $exams)
    {
        $examOrder->exams()->sync($exams);
    }

    public function findWithExams(ExamOrder $examOrder)
    {
        return $examOrder->load('exams');
    }
}
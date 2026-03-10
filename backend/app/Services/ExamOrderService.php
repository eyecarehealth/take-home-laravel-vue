<?php

namespace App\Services;

use App\Models\ExamOrder;

class ExamOrderService
{

    public function all(int $pag = 10)
    {
        return ExamOrder::query()->orderBy('id', 'desc')->paginate($pag);
    }

    public function create(array $data)
    {
        $exams = $data['exams'] ?? [];

        unset($data['exams']);

        $examOrder = ExamOrder::create($data);

        if ($exams !== null) {
            $examOrder->exams()->sync($exams);
        }


    return $examOrder->load('exams');
    }

    public function show(int $id)
    {
        return ExamOrder::with('exams')->findOrFail($id);
    }

    public function update(ExamOrder $examOrder, array $data)
    {
        $examOrder->update($data);
        return $examOrder;
    }

    public function delete(ExamOrder $examOrder)
    {
        $examOrder->delete();
    }
}
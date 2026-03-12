<?php

namespace App\Repositories;

use App\Models\Exam;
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
        $examModels = Exam::query()->whereIn('id', $exams)->get()->keyBy('id');

        $payload = collect($exams)->mapWithKeys(function (int $examId) use ($examModels) {
            $exam = $examModels->get($examId);

            return [
                $examId => [
                    'laterality' => $exam?->laterality,
                    'group' => $exam?->group,
                    'comment' => $exam?->comment,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ];
        })->all();

        $examOrder->exams()->sync($payload);
    }

    public function findWithExams(ExamOrder $examOrder)
    {
        return $examOrder->load('exams');
    }
}
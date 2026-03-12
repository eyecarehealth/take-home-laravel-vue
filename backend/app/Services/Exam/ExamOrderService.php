<?php

namespace App\Services\Exam;

use App\Models\ExamOrder;
use App\Repositories\ExamOrderRepository;

class ExamOrderService
{

    public function __construct(
        private ExamOrderRepository $repository
    ) {
    }

    public function create(array $data)
    {
        $exams = $data['exams'] ?? [];

        unset($data['exams']);

        $examOrder = $this->repository->create($data);

        if ($exams) {
            $this->repository->syncExams($examOrder, $exams);
        }

        return $this->repository->findWithExams($examOrder);
    }

    public function show(int $id)
    {
        return ExamOrder::with('exams')->findOrFail($id);
    }

    public function all(int $pag = 10)
    {
        return ExamOrder::query()->with('exams')->orderBy('id', 'desc')->paginate($pag);
    }
}
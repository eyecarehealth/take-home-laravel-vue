<?php

declare(strict_types=1);

namespace App\Actions\Exam;

use App\Models\Exam;
use App\Repositories\ExamRepository;

final readonly class CreateExam
{
    public function handle(ExamRepository $repository, array $data): Exam
    {
        return $repository->create($data);
    }
}

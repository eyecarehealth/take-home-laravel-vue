<?php

declare(strict_types=1);

namespace App\Actions\Exam;

use App\Repositories\ExamRepository;

final readonly class DestroyExam
{
    public function handle(ExamRepository $repository, int $id): void
    {
        $repository->delete($id);
    }
}

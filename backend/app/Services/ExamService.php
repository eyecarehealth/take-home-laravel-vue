<?php

namespace App\Services;

use App\Models\Exam;
use App\Repositories\ExamRepositoryInterface;
use Illuminate\Support\Collection;

class ExamService
{
    public function __construct(
        private ExamRepositoryInterface $examRepository
    ) {}

    public function getAllExams(): Collection
    {
        return $this->examRepository->getAll();
    }

    public function createExam(array $data): Exam
    {
        return $this->examRepository->create($data);
    }

    public function updateExam(int $id, array $data): Exam
    {
        return $this->examRepository->update($id, $data);
    }

    public function deleteExam(int $id): bool
    {
        return $this->examRepository->delete($id);
    }

    public function findExam(int $id): ?Exam
    {
        return $this->examRepository->findById($id);
    }

    public function getExamsByGroup(string $group): Collection
    {
        return $this->examRepository->getByGroup($group);
    }

    public function getExamsByIds(array $ids): Collection
    {
        return $this->examRepository->getByIds($ids);
    }
}
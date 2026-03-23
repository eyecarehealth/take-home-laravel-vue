<?php

namespace App\Service;

use App\Repositories\Contracts\ExamRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class ExamService
{
    protected $repository;

    public function __construct(ExamRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllExams(): Collection
    {
        return $this->repository->all();
    }

    public function createExam(array $data): Model
    {
        return $this->repository->create($data);
    }

    public function updateExam(int $id, array $data): bool
    {
        return $this->repository->update($id, $data);
    }

    public function deleteExam(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function findExam(int $id): ?Model
    {
        return $this->repository->find($id);
    }

    public function getPaginatedExams(int $perPage, ?string $query = null)
    {
        return $this->repository->paginate($perPage, $query);
    }

    public function getExamGroups(): array
    {
        return $this->repository->getGroups();
    }
}
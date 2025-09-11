<?php

namespace App\Repositories;

use App\Models\Exam;
use Illuminate\Support\Collection;

class ExamRepository implements ExamRepositoryInterface
{
    public function __construct(private Exam $model)
    {
    }

    public function getAll(): Collection
    {
        return $this->model->select('id', 'name', 'laterality', 'comment', 'group')
                          ->orderBy('group')
                          ->orderBy('name')
                          ->get();
    }

    public function getAllPaginated(int $perPage = 50)
    {
        return $this->model->select('id', 'name', 'laterality', 'comment', 'group')
                          ->orderBy('group')
                          ->orderBy('name')
                          ->paginate($perPage);
    }

    public function findById(int $id): ?Exam
    {
        return $this->model->find($id);
    }

    public function create(array $data): Exam
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Exam
    {
        $exam = $this->findById($id);
        if (!$exam) {
            throw new \Exception("Exam not found");
        }
        
        $exam->update($data);
        return $exam->fresh();
    }

    public function delete(int $id): bool
    {
        $exam = $this->findById($id);
        if (!$exam) {
            return false;
        }
        
        return $exam->delete();
    }

    public function getByGroup(string $group): Collection
    {
        return $this->model->select('id', 'name', 'laterality', 'comment', 'group')
                          ->where('group', $group)
                          ->orderBy('name')
                          ->get();
    }

    public function getByIds(array $ids): Collection
    {
        return $this->model->select('id', 'name', 'laterality', 'comment', 'group')
                          ->whereIn('id', $ids)
                          ->orderBy('group')
                          ->orderBy('name')
                          ->get();
    }
}
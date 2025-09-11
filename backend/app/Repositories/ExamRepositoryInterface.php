<?php

namespace App\Repositories;

use App\Models\Exam;
use Illuminate\Support\Collection;

interface ExamRepositoryInterface
{
    public function getAll(): Collection;
    public function getAllPaginated(int $perPage = 50);
    public function findById(int $id): ?Exam;
    public function create(array $data): Exam;
    public function update(int $id, array $data): Exam;
    public function delete(int $id): bool;
    public function getByGroup(string $group): Collection;
    public function getByIds(array $ids): Collection;
}
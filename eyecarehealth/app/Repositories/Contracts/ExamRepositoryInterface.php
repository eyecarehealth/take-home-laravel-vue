<?php

namespace App\Repositories\Contracts;

use illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface ExamRepositoryInterface
{
    public function all(): Collection;

    public function find(int $id): ?Model;

    public function create(array $data): Model;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;

    public function paginate(int $perPage, ?string $query = null);

    public function getGroups(): array;
}
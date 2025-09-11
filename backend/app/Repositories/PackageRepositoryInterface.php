<?php

namespace App\Repositories;

use App\Models\Package;
use Illuminate\Support\Collection;

interface PackageRepositoryInterface
{
    public function getAll(): Collection;
    public function findById(int $id): ?Package;
    public function create(array $data): Package;
    public function update(int $id, array $data): Package;
    public function delete(int $id): bool;
    public function getWithExams(int $id): ?Package;
}
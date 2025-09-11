<?php

namespace App\Repositories;

use App\Models\Package;
use Illuminate\Support\Collection;

class PackageRepository implements PackageRepositoryInterface
{
    public function __construct(private Package $model)
    {
    }

    public function getAll(): Collection
    {
        return $this->model->with('exams')->get();
    }

    public function findById(int $id): ?Package
    {
        return $this->model->find($id);
    }

    public function create(array $data): Package
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Package
    {
        $package = $this->findById($id);
        if (!$package) {
            throw new \Exception("Package not found");
        }
        
        $package->update($data);
        return $package->fresh();
    }

    public function delete(int $id): bool
    {
        $package = $this->findById($id);
        if (!$package) {
            return false;
        }
        
        return $package->delete();
    }

    public function getWithExams(int $id): ?Package
    {
        return $this->model->with('exams')->find($id);
    }
}
<?php

namespace App\Service;

use App\Repositories\Contracts\PackageRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class PackageService
{
    protected $repository;

    public function __construct(PackageRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllPackages(): Collection
    {
        return $this->repository->all();
    }

    public function getPackages(int $perPage, ?string $query = null)
    {
        return $this->repository->paginate($perPage, $query);
    }

    public function createPackage(array $data): Model
    {
        return $this->repository->create($data);
    }

    public function updatePackage(int $id, array $data): bool
    {
        return $this->repository->update($id, $data);
    }

    public function deletePackage(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function findPackage(int $id): ?Model
    {
        return $this->repository->find($id);
    }

}
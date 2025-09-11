<?php

namespace App\Services;

use App\Models\Package;
use App\Repositories\PackageRepositoryInterface;
use Illuminate\Support\Collection;

class PackageService
{
    public function __construct(
        private PackageRepositoryInterface $packageRepository
    ) {}

    public function getAllPackages(): Collection
    {
        return $this->packageRepository->getAll();
    }

    public function createPackage(array $data): Package
    {
        $package = $this->packageRepository->create($data);
        
        if (isset($data['exam_ids'])) {
            $package->exams()->sync($data['exam_ids']);
        }
        
        return $package->load('exams');
    }

    public function updatePackage(int $id, array $data): Package
    {
        $package = $this->packageRepository->update($id, $data);
        
        if (isset($data['exam_ids'])) {
            $package->exams()->sync($data['exam_ids']);
        }
        
        return $package->load('exams');
    }

    public function deletePackage(int $id): bool
    {
        return $this->packageRepository->delete($id);
    }

    public function findPackage(int $id): ?Package
    {
        return $this->packageRepository->findById($id);
    }

    public function getPackageWithExams(int $id): ?Package
    {
        return $this->packageRepository->getWithExams($id);
    }
}
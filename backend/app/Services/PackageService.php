<?php

namespace App\Services;

use App\Repositories\Contracts\IPackageRepository;
use App\UnitOfWork\UnitOfWork;

class PackageService
{
    public function __construct(
        private IPackageRepository $repo,
        private UnitOfWork $uow
    ) {}

    public function getAll()
    {
        return $this->repo->getAllWithExems();
    }

    public function create(array $data)
    {
        $package = $this->repo->create([
            'name' => $data['name'],
            'observations' => $data['observations'] ?? null
        ]);

        $this->uow->commit();

        if (!empty($data['exams'])) {
            $package->exams()->sync($data['exams']);
        }

        return $package;
    }

    public function update(int $id, array $data)
    {
        $package = $this->repo->find($id);
        $updated = $this->repo->update($package, $data);
        $this->uow->commit();
        return $updated;
    }

    public function delete(int $id)
    {
        $package = $this->repo->find($id);
        $this->repo->delete($package);
        $this->uow->commit();
    }
}

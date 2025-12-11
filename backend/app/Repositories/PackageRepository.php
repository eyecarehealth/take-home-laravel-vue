<?php

namespace App\Repositories;

use App\Models\Package;
use App\Repositories\Contracts\IPackageRepository;
use App\UnitOfWork\UnitOfWork;

/**
 * @extends BaseRepository<Package>
 */
class PackageRepository extends BaseRepository implements IPackageRepository
{
    public function __construct(Package $model, UnitOfWork $uow)
    {
        parent::__construct($model, $uow);
    }

    public function getAllWithExems()
    {
        return $this->model::with('exams')->get();
    }
}

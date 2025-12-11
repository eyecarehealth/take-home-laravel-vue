<?php

namespace App\Repositories\Contracts;

use App\Models\Package;

/**
 * @extends IBaseRepository<Package>
 */
interface IPackageRepository extends IBaseRepository
{
    public function getAllWithExems();
}

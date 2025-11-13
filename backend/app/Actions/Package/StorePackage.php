<?php

declare(strict_types=1);

namespace App\Actions\Package;

use App\Models\Package;
use App\Repositories\PackageRepository;

final readonly class StorePackage
{
    public function handle(PackageRepository $repository, array $data): Package
    {
        return $repository->create($data);
    }
}

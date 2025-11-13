<?php

declare(strict_types=1);

namespace App\Actions\Package;

use App\Repositories\PackageRepository;

final readonly class DestroyPackage
{
    public function handle(PackageRepository $repository, int $id): void
    {
        $repository->delete($id);
    }
}

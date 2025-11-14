<?php

declare(strict_types=1);

namespace App\Actions\Package;

use App\Repositories\PackageRepository;
use Illuminate\Support\Facades\DB;

final readonly class DestroyPackage
{
    public function handle(PackageRepository $repository, int $id): void
    {
        DB::transaction(function () use ($id, $repository) {
            $package = $repository->find($id);
            if (! $package) {
                return;
            }

            $package->exams()->detach();
            $repository->delete($id);
        });
    }
}

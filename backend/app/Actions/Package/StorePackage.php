<?php

declare(strict_types=1);

namespace App\Actions\Package;

use App\Models\Package;
use App\Repositories\PackageRepository;
use Illuminate\Support\Facades\DB;

final readonly class StorePackage
{
    public function handle(PackageRepository $repository, array $data): Package
    {
        return DB::transaction(function () use ($repository, $data) {
            $exams = $data['exams'];
            unset($data['exams']);

            $package = $repository->create($data);
            $package->exams()->attach($exams);

            return $package;
        });
    }
}

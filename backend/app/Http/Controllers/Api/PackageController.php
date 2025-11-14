<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Package\DestroyPackage;
use App\Actions\Package\StorePackage;
use App\Http\FormRequests\Api\SavePackageFormRequest;
use App\Http\Resources\PackageResource;
use App\Repositories\PackageRepository;
use Symfony\Component\HttpFoundation\Response;

final readonly class PackageController
{
    public function index(PackageRepository $repository): Response
    {
        $items = $repository->all();

        return jsend(['packages' => PackageResource::collection($items)]);
    }

    public function store(
        SavePackageFormRequest $request,
        PackageRepository $repository,
        StorePackage $action
    ): Response {
        $item = $action->handle($repository, $request->validated());

        return jsend(
            ['package' => new PackageResource($item)],
            'success',
            201
        );
    }

    public function destroy(
        PackageRepository $repository,
        DestroyPackage $action,
        int $id
    ): Response {
        $action->handle($repository, $id);

        return jsend([], 'success', 202);
    }
}

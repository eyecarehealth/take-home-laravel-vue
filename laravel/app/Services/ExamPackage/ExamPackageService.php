<?php

namespace App\Services\ExamPackage;

use App\DataTransferObjects\ExamPackage\ExamPackageData;
use App\DataTransferObjects\ExamPackage\ExamPackageItemData;
use App\Models\ExamPackage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ExamPackageService
{
    public function paginate(?string $query = null, int $perPage = 15): LengthAwarePaginator
    {
        return ExamPackage::query()
            ->with('items.exam')
            ->when($query, static function ($builder, string $term): void {
                $builder->where('name', 'like', '%' . $term . '%');
            })
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function listAll(?string $query = null): Collection
    {
        return ExamPackage::query()
            ->with('items.exam')
            ->when($query, static function ($builder, string $term): void {
                $builder->where('name', 'like', '%' . $term . '%');
            })
            ->orderBy('name')
            ->get();
    }

    public function create(ExamPackageData $data): ExamPackage
    {
        return DB::transaction(function () use ($data) {
            $package = ExamPackage::create($data->toArray());

            $this->syncItems($package, $data->items);

            return $package->load('items.exam');
        });
    }

    public function update(ExamPackage $package, ExamPackageData $data): ExamPackage
    {
        return DB::transaction(function () use ($package, $data) {
            $package->update($data->toArray());

            $this->syncItems($package, $data->items);

            return $package->load('items.exam');
        });
    }

    public function delete(ExamPackage $package): void
    {
        DB::transaction(function () use ($package): void {
            $package->items()->delete();
            $package->delete();
        });
    }

    /**
     * @param  ExamPackageItemData[]  $items
     */
    private function syncItems(ExamPackage $package, array $items): void
    {
        $package->items()->delete();

        if (empty($items)) {
            return;
        }

        $payload = array_map(
            static fn (ExamPackageItemData $item): array => $item->toArray(),
            $items
        );

        $package->items()->createMany($payload);
    }
}

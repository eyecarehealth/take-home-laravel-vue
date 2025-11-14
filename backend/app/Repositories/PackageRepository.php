<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Package;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final readonly class PackageRepository implements Repository
{
    public function all(): Collection
    {
        return $this->builder()->get();
    }

    public function find(int $id): ?Package
    {
        return $this->builder()->findOrFail($id);
    }

    public function create(array $data): Package
    {
        return $this->builder()->create($data);
    }

    public function delete(int $id): void
    {
        $this->builder()->where('id', $id)->delete();
    }

    public function builder(): Builder
    {
        return Package::query();
    }
}

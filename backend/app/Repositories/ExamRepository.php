<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Exam;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final readonly class ExamRepository implements Repository
{
    public function all(): Collection
    {
        return $this->builder()->get();
    }

    public function create(array $data): Exam
    {
        return $this->builder()->create($data);
    }

    public function delete(int $id): void
    {
        $this->builder()->where('id', $id)->delete();
    }

    public function builder(): Builder
    {
        return Exam::query();
    }
}

<?php

namespace App\Services\Exam;

use App\DataTransferObjects\Exam\ExamData;
use App\Models\Exam;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ExamService
{
    public function paginate(?string $query = null, int $perPage = 15): LengthAwarePaginator
    {
        return Exam::query()
            ->when($query, static function ($builder, string $term): void {
                $builder->where(function ($subQuery) use ($term): void {
                    $like = '%' . $term . '%';
                    $subQuery->where('name', 'like', $like)
                        ->orWhere('comment', 'like', $like);
                });
            })
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function listAll(?string $query = null): Collection
    {
        return Exam::query()
            ->when($query, static function ($builder, string $term): void {
                $builder->where('name', 'like', '%' . $term . '%');
            })
            ->orderBy('name')
            ->get();
    }

    public function create(ExamData $data): Exam
    {
        return Exam::create($data->toArray());
    }

    public function update(Exam $exam, ExamData $data): Exam
    {
        $exam->update($data->toArray());

        return $exam->refresh();
    }

    public function delete(Exam $exam): void
    {
        $exam->delete();
    }
}

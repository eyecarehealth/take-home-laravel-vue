<?php

namespace App\Services\ExamRequest;

use App\DataTransferObjects\ExamRequest\ExamRequestData;
use App\DataTransferObjects\ExamRequest\ExamRequestItemData;
use App\Models\Exam;
use App\Models\ExamPackage;
use App\Models\ExamPackageItem;
use App\Models\ExamRequest;
use App\Models\ExamRequestItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExamRequestService
{
    public function paginate(?string $query = null, int $perPage = 15): LengthAwarePaginator
    {
        return ExamRequest::query()
            ->with(['items.exam', 'items.examPackage', 'items.examPackageItem'])
            ->when($query, static function ($builder, string $term): void {
                $builder->where(function ($subQuery) use ($term): void {
                    $like = '%' . $term . '%';
                    $subQuery->where('patient_name', 'like', $like)
                        ->orWhere('doctor_name', 'like', $like);
                });
            })
            ->orderByDesc('requested_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function find(int $id): ExamRequest
    {
        return ExamRequest::with(['items.exam', 'items.examPackage', 'items.examPackageItem'])->findOrFail($id);
    }

    public function create(ExamRequestData $data): ExamRequest
    {
        return DB::transaction(function () use ($data) {
            $request = ExamRequest::create($data->toArray());

            $this->syncItems($request, $data->items);

            return $request->load(['items.exam', 'items.examPackage', 'items.examPackageItem']);
        });
    }

    public function update(ExamRequest $examRequest, ExamRequestData $data): ExamRequest
    {
        return DB::transaction(function () use ($examRequest, $data) {
            $examRequest->update($data->toArray());

            $this->syncItems($examRequest, $data->items);

            return $examRequest->load(['items.exam', 'items.examPackage', 'items.examPackageItem']);
        });
    }

    public function delete(ExamRequest $examRequest): void
    {
        DB::transaction(function () use ($examRequest): void {
            $examRequest->items()->delete();
            $examRequest->delete();
        });
    }

    private function syncItems(ExamRequest $examRequest, ?array $items): void
    {
        if ($items === null) {
            return;
        }

        if ($items === []) {
            $examRequest->items()->delete();

            return;
        }

        $examRequest->items()->delete();

        foreach ($items as $item) {
            $this->createRequestItem($examRequest, $item);
        }
    }

    public function addItem(ExamRequest $examRequest, ExamRequestItemData $itemData): ExamRequestItem
    {
        return DB::transaction(function () use ($examRequest, $itemData) {
            return $this->createRequestItem($examRequest, $itemData);
        });
    }

    public function addPackage(ExamRequest $examRequest, ExamPackage $examPackage): Collection
    {
        $examPackage->loadMissing('items.exam');

        return DB::transaction(function () use ($examRequest, $examPackage) {
            $created = collect();

            foreach ($examPackage->items as $item) {
                $requestItemData = new ExamRequestItemData(
                    examId: $item->exam_id,
                    examPackageId: $examPackage->id,
                    examPackageItemId: $item->id,
                    nameSnapshot: $item->exam->name,
                    group: $item->group ?? $item->exam->group,
                    laterality: $item->laterality ?? $item->exam->laterality,
                    comment: $item->comment ?? $item->exam->comment,
                    packageNameSnapshot: $examPackage->name,
                );

                $created->push(
                    $this->createRequestItem($examRequest, $requestItemData)
                );
            }

            return $created;
        });
    }

    public function removeItem(ExamRequestItem $item): void
    {
        $item->delete();
    }

    private function createRequestItem(ExamRequest $examRequest, ExamRequestItemData $item): ExamRequestItem
    {
        $exam = Exam::find($item->examId);

            if (!$exam) {
                throw ValidationException::withMessages([
                    'items' => ["Exam ID {$item->examId} is invalid."],
                ]);
            }

            $package = null;
            $packageItem = null;

            if ($item->examPackageItemId) {
                $packageItem = ExamPackageItem::with('package', 'exam')->find($item->examPackageItemId);

                if (!$packageItem) {
                    throw ValidationException::withMessages([
                        'items' => ["Exam package item ID {$item->examPackageItemId} is invalid."],
                    ]);
                }

                $package = $packageItem->package;
            } elseif ($item->examPackageId) {
                $package = ExamPackage::find($item->examPackageId);

                if (!$package) {
                    throw ValidationException::withMessages([
                        'items' => ["Exam package ID {$item->examPackageId} is invalid."],
                    ]);
                }
            }

        return $examRequest->items()->create([
                'exam_id' => $exam->id,
                'exam_package_id' => $package?->id,
                'exam_package_item_id' => $packageItem?->id,
                'name_snapshot' => $item->nameSnapshot ?? $exam->name,
                'group' => $item->group
                    ?? $packageItem?->group
                    ?? $exam->group,
                'laterality' => $item->laterality
                    ?? $packageItem?->laterality
                    ?? $exam->laterality,
                'comment' => $item->comment
                    ?? $packageItem?->comment
                    ?? $exam->comment,
                'package_name_snapshot' => $item->packageNameSnapshot
                    ?? $package?->name,
            ]);
    }
}

<?php

namespace App\DataTransferObjects\ExamRequest;

class ExamRequestItemData
{
    public function __construct(
        public readonly int $examId,
        public readonly ?int $examPackageId = null,
        public readonly ?int $examPackageItemId = null,
        public readonly ?string $nameSnapshot = null,
        public readonly ?string $group = null,
        public readonly ?string $laterality = null,
        public readonly ?string $comment = null,
        public readonly ?string $packageNameSnapshot = null,
    ) {
    }

    public static function fromArray(array $attributes): self
    {
        return new self(
            examId: $attributes['exam_id'],
            examPackageId: $attributes['exam_package_id'] ?? null,
            examPackageItemId: $attributes['exam_package_item_id'] ?? null,
            nameSnapshot: $attributes['name_snapshot'] ?? null,
            group: $attributes['group'] ?? null,
            laterality: $attributes['laterality'] ?? null,
            comment: $attributes['comment'] ?? null,
            packageNameSnapshot: $attributes['package_name_snapshot'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'exam_id' => $this->examId,
            'exam_package_id' => $this->examPackageId,
            'exam_package_item_id' => $this->examPackageItemId,
            'name_snapshot' => $this->nameSnapshot,
            'group' => $this->group,
            'laterality' => $this->laterality,
            'comment' => $this->comment,
            'package_name_snapshot' => $this->packageNameSnapshot,
        ];
    }
}


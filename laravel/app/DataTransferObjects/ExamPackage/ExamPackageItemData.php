<?php

namespace App\DataTransferObjects\ExamPackage;

class ExamPackageItemData
{
    public function __construct(
        public readonly int $examId,
        public readonly int $sortOrder,
        public readonly ?string $group,
        public readonly ?string $laterality,
        public readonly ?string $comment,
    ) {
    }

    public static function fromArray(array $attributes): self
    {
        return new self(
            examId: $attributes['exam_id'],
            sortOrder: $attributes['sort_order'] ?? 0,
            group: $attributes['group'] ?? null,
            laterality: $attributes['laterality'] ?? null,
            comment: $attributes['comment'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'exam_id' => $this->examId,
            'sort_order' => $this->sortOrder,
            'group' => $this->group,
            'laterality' => $this->laterality,
            'comment' => $this->comment,
        ];
    }
}


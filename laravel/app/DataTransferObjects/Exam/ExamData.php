<?php

namespace App\DataTransferObjects\Exam;

class ExamData
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $laterality,
        public readonly string $comment,
        public readonly string $group,
    ) {
    }

    public static function fromArray(array $attributes): self
    {
        return new self(
            name: $attributes['name'],
            laterality: $attributes['laterality'] ?? null,
            comment: $attributes['comment'],
            group: $attributes['group'],
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'laterality' => $this->laterality,
            'comment' => $this->comment,
            'group' => $this->group,
        ];
    }
}


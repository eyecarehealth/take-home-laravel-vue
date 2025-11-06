<?php

namespace App\DataTransferObjects\ExamRequest\Print;

class PrintableItemData
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?string $laterality,
        public readonly ?string $comment,
        public readonly ?string $packageName,
    ) {
    }

    public static function fromArray(array $attributes): self
    {
        return new self(
            id: $attributes['id'],
            name: $attributes['name'],
            laterality: $attributes['laterality'] ?? null,
            comment: $attributes['comment'] ?? null,
            packageName: $attributes['package_name'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'laterality' => $this->laterality,
            'comment' => $this->comment,
            'package_name' => $this->packageName,
        ];
    }
}


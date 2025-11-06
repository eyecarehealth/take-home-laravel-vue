<?php

namespace App\DataTransferObjects\ExamRequest;

class ExamRequestData
{
    public function __construct(
        public readonly string $patientName,
        public readonly ?string $patientDocument,
        public readonly string $doctorName,
        public readonly ?string $doctorDocument,
        public readonly \DateTimeInterface $requestedAt,
        public readonly ?string $observations,
        public readonly ?array $items = null,
    ) {
    }

    public static function fromArray(array $attributes): self
    {
        $requestedAt = $attributes['requested_at'] ?? now();

        if (!$requestedAt instanceof \DateTimeInterface) {
            $requestedAt = new \DateTimeImmutable($requestedAt);
        }

        $items = null;

        if (isset($attributes['items']) && is_array($attributes['items'])) {
            $items = array_map(
                static fn (array $item): ExamRequestItemData => ExamRequestItemData::fromArray($item),
                $attributes['items']
            );
        }

        return new self(
            patientName: $attributes['patient_name'],
            patientDocument: $attributes['patient_document'] ?? null,
            doctorName: $attributes['doctor_name'],
            doctorDocument: $attributes['doctor_document'] ?? null,
            requestedAt: $requestedAt,
            observations: $attributes['observations'] ?? null,
            items: $items,
        );
    }

    public function toArray(): array
    {
        return [
            'patient_name' => $this->patientName,
            'patient_document' => $this->patientDocument,
            'doctor_name' => $this->doctorName,
            'doctor_document' => $this->doctorDocument,
            'requested_at' => $this->requestedAt->format('Y-m-d H:i:s'),
            'observations' => $this->observations,
        ];
    }
}

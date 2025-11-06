<?php

namespace App\DataTransferObjects\ExamRequest\Print;

use App\Models\ExamRequest;

class PrintableExamRequestData
{
    /**
     * @param  PrintableGroupData[]  $groups
     */
    public function __construct(
        public readonly ExamRequest $examRequest,
        public readonly array $groups,
    ) {
    }

    public function toArray(): array
    {
        return [
            'request' => [
                'id' => $this->examRequest->id,
                'patient_name' => $this->examRequest->patient_name,
                'patient_document' => $this->examRequest->patient_document,
                'doctor_name' => $this->examRequest->doctor_name,
                'doctor_document' => $this->examRequest->doctor_document,
                'requested_at' => $this->examRequest->requested_at?->toIso8601String(),
                'observations' => $this->examRequest->observations,
            ],
            'groups' => array_map(
                static fn (PrintableGroupData $group): array => $group->toArray(),
                $this->groups
            ),
        ];
    }
}


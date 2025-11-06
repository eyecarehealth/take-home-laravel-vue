<?php

namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExamRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'patient_name' => $this->patient_name,
            'patient_document' => $this->patient_document,
            'doctor_name' => $this->doctor_name,
            'doctor_document' => $this->doctor_document,
            'requested_at' => $this->requested_at?->toIso8601String(),
            'observations' => $this->observations,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'items' => ExamRequestItemResource::collection($this->whenLoaded('items')),
        ];
    }
}

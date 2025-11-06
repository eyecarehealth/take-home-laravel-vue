<?php

namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExamRequestItemResource extends JsonResource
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
            'exam_id' => $this->exam_id,
            'exam_package_id' => $this->exam_package_id,
            'exam_package_item_id' => $this->exam_package_item_id,
            'name_snapshot' => $this->name_snapshot,
            'group' => $this->group,
            'laterality' => $this->laterality,
            'comment' => $this->comment,
            'package_name_snapshot' => $this->package_name_snapshot,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'exam' => new ExamResource($this->whenLoaded('exam')),
            'package' => new ExamPackageResource($this->whenLoaded('examPackage')),
        ];
    }
}

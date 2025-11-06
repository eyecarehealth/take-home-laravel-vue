<?php

namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExamPackageItemResource extends JsonResource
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
            'sort_order' => $this->sort_order,
            'group' => $this->group,
            'laterality' => $this->laterality,
            'comment' => $this->comment,
            'exam' => new ExamResource($this->whenLoaded('exam')),
        ];
    }
}

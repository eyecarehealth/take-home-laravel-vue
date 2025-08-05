<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RequestItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request) : array {
        return [
            'id' => $this->id,
            'exam' => new ExamResource($this->whenLoaded('exam')),
            'package' => new PackageResource($this->whenLoaded('package')),
            'laterality' => $this->laterality,
            'comment' => $this->comment,
            'group' => $this->group,
        ];
    }
}

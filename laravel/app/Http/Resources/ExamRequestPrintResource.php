<?php

namespace App\Http\Resources;

use App\DataTransferObjects\ExamRequest\Print\PrintableExamRequestData;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExamRequestPrintResource extends JsonResource
{
    /**
     * @var PrintableExamRequestData
     */
    public $resource;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return $this->resource->toArray();
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SemesterOfferingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "semester_offering_id" => $this->id,
            "course" => new CourseResource($this->course),
            "total_cadets" => $this->enrollments()->count()
        ];
    }
}

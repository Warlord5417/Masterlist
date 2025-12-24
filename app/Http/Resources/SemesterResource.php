<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SemesterResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "semester_id" => $this->id,
            "nth_semester" => $this->nth_semester,
            "semester_description" => $this->getSemesterDescription(),
            "semester_offerings" => SemesterOfferingResource::collection($this->offerings),
            "total_cadets" => $this->enrollments()->count()
        ];
    }

    private function getSemesterDescription()
    {
        if ($this->nth_semester == '1')
            return "First Semester";
        else return "Second Semester";
    }
}

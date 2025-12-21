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
            "semester_description" => $this->getSemesterDescription(),
            "school_year" => new SchoolYearResource($this->schoolYear)
        ];
    }

    private function getSemesterDescription()
    {
        if ($this->nth_semester == '1')
            return "First Semester";
        else return "Second Semester";
    }
}

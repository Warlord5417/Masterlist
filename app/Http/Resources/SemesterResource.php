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

        $totalMaleCadets = $this
            ->enrollments()
            ->male()
            ->count();

        $totalFemaleCadets = $this->enrollments()
            ->female()
            ->count();

        $totalCadets = $totalFemaleCadets + $totalMaleCadets;

        return [
            "semester_id" => $this->id,
            "schoolYear" => new SchoolYearResource($this->schoolYear),
            "nth_semester" => $this->nth_semester,
            "semester_description" => $this->getSemesterDescription(),
            "total_male_cadets" => $totalMaleCadets,
            "total_female_cadets" => $totalFemaleCadets,
            "total_cadets" => $totalCadets,
            "semester_offerings" => SemesterOfferingResource::collection($this->offerings),
        ];
    }

    private function getSemesterDescription()
    {
        if ($this->nth_semester == '1')
            return "First Semester";
        else return "Second Semester";
    }
}

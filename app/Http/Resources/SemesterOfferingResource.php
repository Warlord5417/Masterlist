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
        $totalMaleCadets = $this
            ->cadets()
            ->male()
            ->count();

        $totalFemaleCadets = $this
            ->cadets()
            ->female()
            ->count();

        $totalCadets = $totalFemaleCadets + $totalMaleCadets;

        return [
            "semester_offering_id" => $this->id,
            "course" => new CourseResource($this->course),
            "total_male_cadets" => $totalMaleCadets,
            "total_female_cadets" => $totalFemaleCadets,
            "total_cadets" => $totalCadets,

        ];
    }
}

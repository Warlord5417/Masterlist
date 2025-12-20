<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SchoolYearResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "school_year_id" => $this->id,
            "school_year_description" => $this->getSchoolYearDescription(),
            "no_of_semesters" => $this->semesters()->count(),
            "start" => $this->start,
            "end" => $this->end
        ];
    }

    private function getSchoolYearDescription()
    {
        return "SY " . date('Y', strtotime($this->start)) . "-" . date('Y', strtotime($this->end));
    }
}

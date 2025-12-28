<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnrollmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        $course = $this
            ->semesterOffering()
            ->first()
            ->course()
            ->first();

        return [
            "enrollment_id" => $this->id,
            "cadet" => new CadetResource($this->cadet),
            "semester_offering_id" => $this->semester_offering_id,
            "course" => new CourseResource($course)
        ];
    }
}

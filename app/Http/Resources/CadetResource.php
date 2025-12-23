<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CadetResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "cadet_id" => $this->id,
            "edp_number" => $this->edp_number,
            "serial_number" => $this->serial_number,
            "first_name" => $this->first_name,
            "middle_name" => $this->middle_name,
            "last_name" => $this->last_name,
            "sex" => $this->sex,
            "date_of_birth" => $this->date_of_birth,
            "blood_type" => $this->blood_type,
            "height_in_meters" => $this->height_in_meters,
            "weight_in_kilograms" => $this->weight_in_kilograms
        ];
    }
}

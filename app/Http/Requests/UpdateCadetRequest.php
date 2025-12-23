<?php

namespace App\Http\Requests;

use App\Rules\SexRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCadetRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        $cadetId = $this->route('cadet')->id;
        $uniqueRule = Rule::unique('cadets')
            ->ignore($cadetId);

        return [
            "edp_number" => ["integer", "required", $uniqueRule],
            "serial_number" => ["string", "required", $uniqueRule],
            "first_name" => "string|required",
            "middle_name" => "string|nullable",
            "last_name" => "string|required",
            "sex" => ["string", "required", new SexRule()],
            "date_of_birth" => "date|required",
            "blood_type" => "string|nullable",
            "height_in_meters" => "numeric|required",
            "weight_in_kilograms" => "numeric|required"
        ];
    }
}

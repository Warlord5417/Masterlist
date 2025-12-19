<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSchoolYearRequest extends FormRequest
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
        return [
            "start" => [
                "required",
                "date",
                Rule::unique('school_years')->where('end', $this->end)->ignore($this->route('schoolYear')->id)
            ],
            "end" => ['date']
        ];
    }

    public function messages()
    {
        return [
            "start.unique" => "That SchoolYear is already exists"
        ];
    }
}

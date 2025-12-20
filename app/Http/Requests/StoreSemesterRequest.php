<?php

namespace App\Http\Requests;

use App\Rules\NthSemesterRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSemesterRequest extends FormRequest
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
            "nth_semester" => [
                new NthSemesterRule(),
                "numeric",
                "required",
                Rule::unique('semesters')
                    ->where('school_year_id', $this->route('schoolYear')->id)
            ]
        ];
    }

    public function messages()
    {
        return [
            "nth_semester.unique" => "This Semester already exists"
        ];
    }
}

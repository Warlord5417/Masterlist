<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSemesterOfferingRequest extends FormRequest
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
        $semester_id = $this->route('semester')->id;

        $semesterRule = Rule::unique('semester_offerings')
            ->where('semester_id', $semester_id);

        $courseRule = Rule::exists('courses', 'id');

        return [
            "course_id" => ['required', 'numeric', $courseRule, $semesterRule]
        ];
    }

    public function messages()
    {
        return [
            "course_id.unique" => "The course is already being offered",
            "course_id.exists" => "The course does not exists"
        ];
    }
}

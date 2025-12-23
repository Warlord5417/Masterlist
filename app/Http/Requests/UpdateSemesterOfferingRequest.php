<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSemesterOfferingRequest extends StoreSemesterOfferingRequest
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
        $semesterId = $this->route('semester')->id;
        $semesterRule = Rule::unique('semester_offerings')
            ->where('semester_id', $semesterId)
            ->ignore($this->route('offeringId'));

        $courseRule = Rule::exists('courses', 'id');

        return [
            "course_id" => ['required', 'integer', $courseRule, $semesterRule]
        ];
    }
}

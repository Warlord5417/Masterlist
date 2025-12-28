<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnrollmentRequest extends FormRequest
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
        $cadetRule = Rule::unique('enrollments')
            ->where('cadet_id', $cadetId);

        $semesterOfferingRule = Rule::exists('semester_offerings', 'id');


        return [
            "semester_offering_id" => ["required", "integer", $semesterOfferingRule, $cadetRule]
        ];
    }

    public function messages()
    {
        return [
            "semester_offering_id.unique" => "That course has already been enrolled",
            "semester_offering_id.exists" => "That offering does not exist"
        ];
    }
}

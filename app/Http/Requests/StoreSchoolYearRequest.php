<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSchoolYearRequest extends FormRequest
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
            "start" => ["date", "required", Rule::unique('school_years')->where('end', $this->end)],
            "end" => ["date", "nullable"]
        ];
    }

    public function messages()
    {
        return [
            "start.unique" => "This SchoolYear already exists"
        ];
    }
}

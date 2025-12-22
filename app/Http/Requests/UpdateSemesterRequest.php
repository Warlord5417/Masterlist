<?php

namespace App\Http\Requests;

use App\Rules\NthSemesterRule;
use Illuminate\Validation\Rule;

class UpdateSemesterRequest extends StoreSemesterRequest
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
        $rule = Rule::unique('semesters')
            ->where("school_year_id", $this->route('schoolYear')->id)
            ->ignore($this->route('semesterId'));

        return [
            "nth_semester" => [
                "required",
                "numeric",
                $rule,
                new NthSemesterRule()
            ]
        ];
    }
}

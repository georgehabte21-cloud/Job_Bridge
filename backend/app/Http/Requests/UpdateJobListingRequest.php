<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJobListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            
            'job_category_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('job_categories', 'id')
                    ->where('is_active', true),
            ],
            'title' => ['sometimes', 'required', 'string', 'max:200'],
            'description' => ['sometimes', 'required', 'string'],
            'responsibilities' => ['sometimes', 'nullable', 'string'],
            'requirements' => ['sometimes', 'nullable', 'string'],
            'location' => ['sometimes', 'nullable', 'string', 'max:255'],
            'employment_type' => [
                'sometimes',
                'required',
                'string',
                'max:50',
            ],
            'workplace_type' => [
                'sometimes',
                'required',
                'string',
                'max:50',
            ],
            'salary_min' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'salary_max' => [
                'sometimes',
                'nullable',
                'numeric',
                'min:0',
                'gte:salary_min',
            ],
            'salary_currency' => [
                'sometimes',
                'required',
                'string',
                'size:3',
            ],
            'starts_at' => [
                'sometimes',
                'required',
                'date',
                'after_or_equal:today',
            ],
            'closes_at' => [
                'sometimes',
                'required',
                'date',
                'after_or_equal:today',
                'after_or_equal:starts_at',
            ],
        ];
    }
}

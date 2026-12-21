<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJobListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_id' => [
                'required',
                'integer',
                'exists:companies,id',
            ],
            'job_category_id' => [
                'required',
                'integer',
                Rule::exists('job_categories', 'id')
                    ->where('is_active', true),
            ],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string'],
            'responsibilities' => ['nullable', 'string'],
            'requirements' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['required', 'string', 'max:50'],
            'workplace_type' => ['required', 'string', 'max:50'],
            'salary_min' => ['nullable', 'numeric', 'min:0'],
            'salary_max' => [
                'nullable',
                'numeric',
                'min:0',
                'gte:salary_min',
            ],
            'salary_currency' => [
                'sometimes',
                'string',
                'size:3',
            ],

            'starts_at' => ['required', 'date', 'after_or_equal:today'],
            'closes_at' => ['required', 'date', 'after_or_equal:starts_at'],
        ];
    }
}

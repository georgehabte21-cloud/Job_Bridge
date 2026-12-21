<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJobApplicationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in([
                    'pending',
                    'reviewing',
                    'shortlisted',
                    'rejected',
                ]),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Please select an application status.',
            'status.in' => 'The selected application status is invalid.',
        ];
    }
}
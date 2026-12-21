<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRecruiterProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone' => [
                'sometimes', 'nullable', 'string', 'max:30',
            ],

            'job_title' => [
                'sometimes', 'nullable', 'string', 'max:255',
            ],

            'bio' => [
                'sometimes', 'nullable', 'string', 'max:3000',
            ],
        ];
    }
}

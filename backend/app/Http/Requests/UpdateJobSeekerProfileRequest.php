<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJobSeekerProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'professional_title' => [
                'sometimes', 'nullable', 'string', 'max:255',
            ],

            'phone' => [
                'sometimes', 'nullable', 'string', 'max:30',
            ],

            'location' => [
                'sometimes', 'nullable', 'string', 'max:255',
            ],

            'bio' => [
                'sometimes', 'nullable', 'string', 'max:3000',
            ],

            'skills' => [
                'sometimes', 'nullable', 'array', 'max:50',
            ],

            'skills.*' => [
                'string', 'max:100',
            ],

            'education' => [
                'sometimes', 'nullable', 'string', 'max:5000',
            ],

            'experience' => [
                'sometimes', 'nullable', 'string', 'max:5000',
            ],
        ];
    }
}

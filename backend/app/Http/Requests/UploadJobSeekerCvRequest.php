<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadJobSeekerCvRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()
            ->roles()
            ->where('slug', 'job-seeker')
            ->exists();
    }

    public function rules(): array
    {
        return [
            'cv' => [
                'required',
                'file',
                'mimes:pdf,doc,docx',
                'max:5120',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'cv.required' => 'Please select your CV.',
            'cv.mimes' => 'Your CV must be a PDF, DOC, or DOCX file.',
            'cv.max' => 'Your CV must not exceed 5 MB.',
        ];
    }
}
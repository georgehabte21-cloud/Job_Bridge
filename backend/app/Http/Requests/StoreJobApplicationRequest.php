<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class StoreJobApplicationRequest extends FormRequest
{
    /**
     * Determine if the authenticated user can submit this request.
     */
    public function authorize(): bool
    {
        // Authentication is enforced by auth:sanctum on the API route.
        return $this->user() !== null;
    }

    /**
     * Get the validation rules for a job application.
     */
    public function rules(): array
    {
        return [
            'job_listing_id' => [
                'required',
                'integer',
                'exists:job_listings,id',
            ],

            'cv' => [
                'required',
                'file',
                File::types(['pdf'])->max(5120),
                'mimetypes:application/pdf',
            ],

            'cover_letter' => [
                'required',
                'nullable',
                'string',
                'max:5000',
            ],
        ];
    }

    /**
     * Validate that the uploaded file has a PDF signature.
     */
    public function after(): array
    {
        return [
            function ($validator): void {
                $file = $this->file('cv');

                if (!$file || !$file->isValid()) {
                    return;
                }

                $handle = fopen($file->getRealPath(), 'rb');

                if ($handle === false) {
                    $validator->errors()->add(
                        'cv',
                        'The uploaded CV could not be read.'
                    );

                    return;
                }

                try {
                    $signature = fread($handle, 5);
                } finally {
                    fclose($handle);
                }

                if ($signature !== '%PDF-') {
                    $validator->errors()->add(
                        'cv',
                        'The uploaded file must contain a valid PDF signature.'
                    );
                }
            },
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'job_listing_id.required' => 'Please select a job.',
            'job_listing_id.exists' => 'The selected job does not exist.',
            'cv.required' => 'Please upload your CV.',
            'cv.file' => 'Your CV must be an uploaded file.',
            'cv.max' => 'Your CV must not exceed 5 MB.',
            'cv.mimes' => 'Your CV must be a PDF file.',
            'cv.mimetypes' => 'The uploaded file must be a PDF.',
            'cover_letter.max' => 'Your cover letter must not exceed 5000 characters.',
        ];
    }
}

<?php

namespace App\Http\Requests\Notification;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NotificationIndexRequest extends FormRequest
{
    /**
     * Determine whether the user is authorized
     * to retrieve their notifications.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Validation rules for notification listing.
     */
    public function rules(): array
    {
        return [
            'page' => [
                'sometimes',
                'integer',
                'min:1',
            ],

            'per_page' => [
                'sometimes',
                'integer',
                'min:1',
                'max:50',
            ],

            'status' => [
                'sometimes',
                'string',
                Rule::in(['all', 'read', 'unread']),
            ],

            'sort' => [
                'sometimes',
                'string',
                Rule::in(['latest', 'oldest']),
            ],
        ];
    }

    /**
     * Default values for optional query parameters.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'per_page' => $this->input('per_page', 15),
            'status' => $this->input('status', 'all'),
            'sort' => $this->input('sort', 'latest'),
        ]);
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'page.integer' => 'Page must be a valid number.',
            'page.min' => 'Page must be at least 1.',

            'per_page.integer' => 'Items per page must be a valid number.',
            'per_page.min' => 'Items per page must be at least 1.',
            'per_page.max' => 'You can retrieve a maximum of 50 notifications per page.',

            'status.in' => 'Status must be all, read, or unread.',
            'sort.in' => 'Sort must be latest or oldest.',
        ];
    }
}

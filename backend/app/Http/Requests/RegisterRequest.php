<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
        ];
    }

    public function messages(): array
    {
        if (app()->getLocale() === 'am') {
            return [
                'name.required' => 'እባክዎ ሙሉ ስምዎን ያስገቡ።',
                'name.max' => 'ስምዎ ከ255 ቁምፊዎች መብለጥ የለበትም።',
                'email.required' => 'እባክዎ ኢሜይል ያስገቡ።',
                'email.email' => 'ትክክለኛ የኢሜይል አድራሻ ያስገቡ።',
                'email.unique' => 'ይህ ኢሜይል አስቀድሞ ተመዝግቧል።',
                'password.min' => 'የይለፍ ቃሉ ቢያንስ 8 ቁምፊዎች መሆን አለበት።',
                'password.max' => 'የይለፍ ቃሉ ከ255 ቁምፊዎች መብለጥ የለበትም።',
                'password.required' => 'እባክዎ የይለፍ ቃል ያስገቡ።',
                'password.confirmed' => 'የይለፍ ቃሎቹ አይዛመዱም።',
            ];
        }

        return [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'password.min' => 'The password must be at least 8 characters.',
            'password.max' => 'The password may not exceed 255 characters.',
            'password.required' => 'Please enter a password.',
            'password.confirmed' => 'The password confirmation does not match.',
        ];
    }
}

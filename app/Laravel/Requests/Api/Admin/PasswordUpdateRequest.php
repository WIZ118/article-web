<?php

namespace App\Laravel\Requests\Api\Admin;

use App\Laravel\Requests\ApiRequestManager;
use Illuminate\Validation\Rules\Password;

class PasswordUpdateRequest extends ApiRequestManager
{
    public function rules(): array
    {
        return [
            'current_password' => 'required|string|max:255',
            'password' => [
                'required',
                'string',
                'max:255',
                'confirmed',
                'different:current_password',
                Password::min(8)->mixedCase()->numbers()->symbols(),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required' => 'Current password is required.',
            'password.required' => 'A new password is required.',
            'password.min' => 'The password must be at least 8 characters.',
            'password.mixed' => 'The password must contain at least one uppercase and one lowercase letter.',
            'password.numbers' => 'The password must contain at least one number.',
            'password.symbols' => 'The password must contain at least one special character.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password.different' => 'The new password must be different from the current password.',
        ];
    }
}

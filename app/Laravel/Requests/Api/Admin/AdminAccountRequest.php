<?php

namespace App\Laravel\Requests\Api\Admin;

use App\Laravel\Requests\ApiRequestManager;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminAccountRequest extends ApiRequestManager
{
    public function rules(): array
    {
        $isUpdate = $this->route('id') !== null;

        if ($isUpdate) {
            return [
                'name' => 'sometimes|required|string|max:255',
                'email' => [
                    'sometimes',
                    'required',
                    'email',
                    'max:255',
                    'regex:/^[^@\s]+@[^@\s]+\.com$/i',
                    Rule::unique('admin', 'email')->ignore($this->route('id')),
                ],
                'password' => [
                    'sometimes',
                    'required',
                    'string',
                    'max:255',
                    'confirmed',
                    Password::min(8)->mixedCase()->numbers()->symbols(),
                ],
            ];
        }

        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                'regex:/^[^@\s]+@[^@\s]+\.com$/i',
                Rule::unique('admin', 'email'),
            ],
            'password' => [
                'required',
                'string',
                'max:255',
                'confirmed',
                Password::min(8)->mixedCase()->numbers()->symbols(),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email is already registered.',
            'email.regex' => 'The email address must contain "@" and end with ".com".',
            'password.required' => 'Password is required.',
            'password.min' => 'The password must be at least 8 characters.',
            'password.mixed' => 'The password must contain at least one uppercase and one lowercase letter.',
            'password.numbers' => 'The password must contain at least one number.',
            'password.symbols' => 'The password must contain at least one special character.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}

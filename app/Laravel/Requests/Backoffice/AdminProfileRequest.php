<?php

namespace App\Laravel\Requests\Backoffice;

use App\Laravel\Requests\RequestManager;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminProfileRequest extends RequestManager
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                'regex:/^[^@\s]+@[^@\s]+\.com$/i',
                Rule::unique('admin', 'email')->ignore($this->route('id')),
            ],
            'password' => [
                'required',
                'string',
                'max:255',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.max' => 'The email address may not be greater than 255 characters.',
            'email.unique' => 'This email is already registered.',
            'email.regex' => 'The email address must contain "@" and end with ".com".',
            'password.required' => 'Password is required.',
            'password.string' => 'The password must be a valid string.',
            'password.min' => 'The password must be at least 8 characters.',
            'password.mixed' => 'The password must contain at least one uppercase and one lowercase letter.',
            'password.numbers' => 'The password must contain at least one number.',
            'password.symbols' => 'The password must contain at least one special character.',
            'password.confirmed' => 'Password confirmation does not match.',
            'profile_photo.image' => 'The profile picture must be an image.',
            'profile_photo.mimes' => 'Use a JPG, PNG, or WebP image.',
            'profile_photo.max' => 'The profile picture may not be larger than 2 MB.',
        ];
    }
}

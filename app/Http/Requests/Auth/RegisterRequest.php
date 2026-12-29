<?php

namespace App\Http\Requests\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /**
     * Save every email in lowercase, so that the same address
     * cannot be registered twice with different capital letters.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->email)) {
            $this->merge(['email' => Str::lower($this->email)]);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'password' => ['required', 'string', 'confirmed', 'max:72', Password::min(8)->letters()->numbers()],

            // Only Donor and Seeker are accepted, even if the form is tampered with.
            'role' => ['required', Rule::enum(UserRole::class)->only(UserRole::publicRoles())],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered. Please log in instead.',
            'password.required' => 'Please choose a password.',
            'password.confirmed' => 'The two passwords do not match.',
            'role.required' => 'Please choose Donor or Seeker.',
            'role' => 'Please choose Donor or Seeker.',
        ];
    }
}

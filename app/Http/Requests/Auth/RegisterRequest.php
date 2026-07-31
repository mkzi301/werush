<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare inputs for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => $this->email ? trim(strtolower($this->email)) : null,
            'name'  => $this->name ? trim($this->name) : null,
            'phone' => $this->phone ? trim($this->phone) : null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class . ',email'],
            'phone'    => ['required', 'string', 'max:20', 'regex:/^\+?[0-9\s\-()]+$/', 'unique:' . User::class . ',phone'],
            'password' => [
                'required', 
                'confirmed', 
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
            'terms'    => ['accepted'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'phone.regex'     => 'The phone number format is invalid.',
            'phone.unique'    => 'This phone number has already been registered.',
            'terms.accepted'  => 'You must accept the Terms and Conditions to proceed.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class SignupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El campo nombre es obligatorio',
            'email.required' => 'El campo email es obligatorio',
            'email.email' => 'El campo email debe ser una dirección de correo válida',
            'email.unique' => 'El email ya está registrado',
            'password.required' => 'El campo password es obligatorio',
            'password.min' => 'El password debe tener al menos :min caracteres',
            'password.confirmed' => 'Los passwords no coinciden',
            'password.mixed' => 'El password debe contener al menos una letra mayúscula y una minúscula',
            'password.numbers' => 'El password debe contener al menos un número',
            'password.symbols' => 'El password debe contener al menos un símbolo',
            'password.uncompromised' => 'El password ha sido comprometido en una filtración de datos, elige otro',
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', 
                Password::min(8)
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised()
            ]
        ];
    }
}

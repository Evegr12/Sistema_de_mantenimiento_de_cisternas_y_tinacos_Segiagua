<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required',
            'email' => 'required|unique:users,email',
            'username' => 'required|unique:users,username', //unico en todos los usuarios
            'password' => 'required|min:8', //minimo 8 caracteres
            'password_confirmation' => 'required|same:password', //la confirmacion debe ser igual al password
            'role' => 'required|string|in:administrador,capturista,extractor,limpiador,llenador'
        ];
    }
}

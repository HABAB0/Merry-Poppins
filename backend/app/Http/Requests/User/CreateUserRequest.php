<?php

namespace App\Http\Requests\User;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateUserRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'role_id' => ['required', 'uuid', 'exists:roles,id',],
            'name' => ['required', 'string', 'max:255',],
            'surname' => ['required', 'string', 'max:255',],
            'patronymic' => ['nullable', 'string', 'max:255',],
            'login' => ['required', 'string', 'min:6', 'max:255', 'unique:users,login',],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email',],
            'password' => ['required', 'string', 'min:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'role_id.required' => 'Выберите роль пользователя.',
            'role_id.uuid' => 'Некорректный идентификатор роли.',
            'role_id.exists' => 'Выбранная роль не существует.',

            'name.required' => 'Введите имя.',
            'surname.required' => 'Введите фамилию.',

            'login.required' => 'Введите логин.',
            'login.min' => 'Логин должен содержать минимум 6 символов.',
            'login.unique' => 'Такой логин уже занят.',

            'email.email' => 'Введите корректный email.',
            'email.unique' => 'Этот email уже используется.',

            'password.required' => 'Введите пароль.',
            'password.min' => 'Пароль должен содержать минимум 6 символов.',
        ];
    }
}

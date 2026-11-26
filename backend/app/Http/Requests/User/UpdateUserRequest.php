<?php

namespace App\Http\Requests\User;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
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
            'role_id' => ['sometimes', 'required', 'uuid', 'exists:roles,id'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'surname' => ['sometimes', 'required', 'string', 'max:255'],
            'patronymic' => ['sometimes', 'nullable', 'string', 'max:255'],
            'login' => ['sometimes', 'required', 'string', 'min:6', 'max:255', Rule::unique('users', 'login')->ignore($this->route('user'))],
            'email' => ['sometimes', 'nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->route('user'))],
            'password' => ['sometimes', 'nullable', 'string', 'min:6'],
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

            'password.min' => 'Пароль должен содержать минимум 6 символов.',
        ];
    }
}

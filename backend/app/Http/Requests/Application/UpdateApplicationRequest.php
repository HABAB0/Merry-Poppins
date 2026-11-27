<?php

namespace App\Http\Requests\Application;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateApplicationRequest extends FormRequest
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
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'phone' => ['sometimes', 'required', 'string', 'max:255'],
            'comment' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'status' => ['sometimes', 'required', 'string', 'in:new,processing,done'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Введите имя родителя.',
            'name.max' => 'Имя не должно превышать 255 символов.',

            'phone.required' => 'Введите телефон.',
            'phone.max' => 'Телефон не должен превышать 255 символов.',

            'comment.max' => 'Комментарий не должен превышать 2000 символов.',

            'status.required' => 'Выберите статус заявки.',
            'status.in' => 'Некорректный статус заявки.',
        ];
    }
}

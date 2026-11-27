<?php

namespace App\Http\Requests\Group;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateGroupRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255', 'unique:groups,name'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Введите название группы.',
            'name.max' => 'Название группы не должно превышать 255 символов.',
            'name.unique' => 'Группа с таким названием уже существует.',
        ];
    }
}

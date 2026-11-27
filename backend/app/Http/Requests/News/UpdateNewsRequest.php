<?php

namespace App\Http\Requests\News;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateNewsRequest extends FormRequest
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
            'description' => ['sometimes', 'nullable', 'string'],
            'images' => ['sometimes', 'nullable', 'string'],
            'category_ids' => ['sometimes', 'nullable', 'array'],
            'category_ids.*' => ['exists:categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Введите заголовок новости.',
            'name.max' => 'Заголовок не должен превышать 255 символов.',

            'category_ids.array' => 'Некорректный список категорий.',
            'category_ids.*.exists' => 'Выбранная категория не существует.',
        ];
    }
}

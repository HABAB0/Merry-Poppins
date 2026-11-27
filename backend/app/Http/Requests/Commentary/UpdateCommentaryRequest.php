<?php

namespace App\Http\Requests\Commentary;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCommentaryRequest extends FormRequest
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
            'user_id' => ['sometimes', 'required', 'uuid', 'exists:users,id'],
            'text' => ['sometimes', 'required', 'string', 'max:2000'],
            'rating' => ['sometimes', 'required', 'integer', 'min:1', 'max:5'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Выберите автора отзыва.',
            'user_id.uuid' => 'Некорректный идентификатор автора.',
            'user_id.exists' => 'Выбранный автор не существует.',

            'text.required' => 'Введите текст отзыва.',
            'text.max' => 'Текст отзыва не должен превышать 2000 символов.',

            'rating.required' => 'Укажите оценку.',
            'rating.integer' => 'Оценка должна быть числом.',
            'rating.min' => 'Оценка должна быть не ниже 1.',
            'rating.max' => 'Оценка должна быть не выше 5.',
        ];
    }
}

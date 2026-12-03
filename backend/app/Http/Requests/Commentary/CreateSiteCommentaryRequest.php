<?php

namespace App\Http\Requests\Commentary;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateSiteCommentaryRequest extends FormRequest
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
            'text' => ['required', 'string', 'max:2000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ];
    }

    public function messages(): array
    {
        return [
            'text.required' => 'Введите текст отзыва.',
            'text.max' => 'Текст отзыва не должен превышать 2000 символов.',

            'rating.required' => 'Укажите оценку.',
            'rating.integer' => 'Оценка должна быть числом.',
            'rating.min' => 'Оценка должна быть не ниже 1.',
            'rating.max' => 'Оценка должна быть не выше 5.',
        ];
    }
}

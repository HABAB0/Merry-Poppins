<?php

namespace App\Http\Requests\Kid;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateKidRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        foreach (['group_id', 'pricing_plans_id', 'patronymic'] as $field) {
            if ($this->input($field) === '') {
                $this->merge([$field => null]);
            }
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'group_id' => ['sometimes', 'nullable', 'integer', 'exists:groups,id'],
            'pricing_plans_id' => ['sometimes', 'nullable', 'integer', 'exists:pricing_plans,id'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'surname' => ['sometimes', 'required', 'string', 'max:255'],
            'patronymic' => ['sometimes', 'nullable', 'string', 'max:255'],
            'birth_date' => ['sometimes', 'required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'user_ids' => ['sometimes', 'nullable', 'array'],
            'user_ids.*' => ['uuid', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'group_id.integer' => 'Некорректный идентификатор группы.',
            'group_id.exists' => 'Выбранная группа не существует.',

            'pricing_plans_id.integer' => 'Некорректный идентификатор тарифа.',
            'pricing_plans_id.exists' => 'Выбранный тариф не существует.',

            'name.required' => 'Введите имя ребёнка.',
            'name.max' => 'Имя не должно превышать 255 символов.',

            'surname.required' => 'Введите фамилию ребёнка.',
            'surname.max' => 'Фамилия не должна превышать 255 символов.',

            'patronymic.max' => 'Отчество не должно превышать 255 символов.',

            'birth_date.required' => 'Укажите дату рождения.',
            'birth_date.date_format' => 'Дата рождения должна быть в формате ГГГГ-ММ-ДД.',
            'birth_date.before_or_equal' => 'Дата рождения не может быть в будущем.',

            'user_ids.array' => 'Выберите родителей списком.',
            'user_ids.*.uuid' => 'Некорректный идентификатор родителя.',
            'user_ids.*.exists' => 'Выбранный родитель не существует.',
        ];
    }
}

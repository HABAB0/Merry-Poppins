<?php

namespace App\Http\Requests\Worker;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateWorkerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status_id' => ['sometimes', 'required', 'integer', 'exists:worker_statuses,id'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'surname' => ['sometimes', 'required', 'string', 'max:255'],
            'patronymic' => ['sometimes', 'nullable', 'string', 'max:255'],
            'experience' => ['sometimes', 'required', 'integer', 'min:0', 'max:80'],
            'post' => ['sometimes', 'required', 'string', 'max:255'],
            'certificates' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}

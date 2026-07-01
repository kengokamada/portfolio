<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:5000'],
            'priority' => ['required', 'integer', Rule::in([1, 2, 3])],
            'category' => ['required', 'string', 'max:60'],
            'deadline' => ['nullable', 'date'],
            'completed' => ['sometimes', 'boolean'],
        ];
    }
}

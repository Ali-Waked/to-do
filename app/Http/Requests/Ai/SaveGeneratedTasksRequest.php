<?php

namespace App\Http\Requests\Ai;

use Illuminate\Foundation\Http\FormRequest;

class SaveGeneratedTasksRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'tasks' => 'required|array|min:1|max:50',
            'tasks.*.title' => 'required|string|max:255',
            'tasks.*.description' => 'nullable|string|max:1000',
            'tasks.*.priority' => 'nullable|in:low,medium,high',
            'tasks.*.category_id' => 'nullable|exists:categories,id',
            'tasks.*.category_name' => 'nullable|string|max:255',
            'tasks.*.due_date' => 'nullable|date',
            'tasks.*.subtasks' => 'nullable|array',
            'tasks.*.subtasks.*' => 'string|max:255',
        ];
    }
}

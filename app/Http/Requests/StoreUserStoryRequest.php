<?php

namespace App\Http\Requests;

use App\Enums\TaskPriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreUserStoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'epic_id' => 'required|exists:epics,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'acceptance_criteria' => 'nullable|array',
            'acceptance_criteria.*' => 'string|max:500',
            'priority' => ['nullable', new Enum(TaskPriority::class)],
            'story_points' => 'nullable|integer|min:1|max:100',
            'status' => 'nullable|string|in:backlog,todo,in_progress,completed',
        ];
    }
}

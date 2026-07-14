<?php

namespace App\Http\Requests;

use App\Enums\TaskPriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreProductBacklogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'user_story_id' => 'nullable|exists:user_stories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'priority' => ['nullable', new Enum(TaskPriority::class)],
            'position' => 'nullable|integer|min:0',
            'status' => 'nullable|string|in:backlog,todo,in_progress,completed',
        ];
    }
}

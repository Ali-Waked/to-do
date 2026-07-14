<?php

namespace App\Http\Requests\Ai;

use Illuminate\Foundation\Http\FormRequest;

class IdeaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'idea' => 'required|string|min:5|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'idea.required' => 'Please provide an idea to generate tasks from.',
            'idea.min' => 'Your idea must be at least 5 characters.',
            'idea.max' => 'Your idea must not exceed 1000 characters.',
        ];
    }
}

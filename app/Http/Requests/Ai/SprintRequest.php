<?php

namespace App\Http\Requests\Ai;

use Illuminate\Foundation\Http\FormRequest;

class SprintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'idea' => 'required|string|min:5|max:1000',
            'sprint_duration' => 'nullable|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'idea.required' => 'Please provide an idea to generate the backlog from.',
            'idea.min' => 'Your idea must be at least 5 characters.',
            'idea.max' => 'Your idea must not exceed 1000 characters.',
        ];
    }
}

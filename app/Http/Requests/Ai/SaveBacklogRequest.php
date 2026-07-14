<?php

namespace App\Http\Requests\Ai;

use Illuminate\Foundation\Http\FormRequest;

class SaveBacklogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'project_id' => 'required|exists:projects,id',
            'data' => 'required|array',
            'data.epics' => 'nullable|array',
            'data.backlog' => 'nullable|array',
            'data.sprints' => 'nullable|array',
        ];
    }
}

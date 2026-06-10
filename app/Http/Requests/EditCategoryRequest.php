<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use App\Enums\CategoryIcon;
use App\Enums\CategoryColor;

class EditCategoryRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'color' => ['required', new Enum(CategoryColor::class)],
            'icon' => ['required', new Enum(CategoryIcon::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The category name is required.',
            'name.max' => 'The category name cannot exceed 255 characters.',
            'description.max' => 'The description cannot exceed 1000 characters.',
            'due_date.date' => 'The due date must be a valid date.',
            'reminder_time.date' => 'The reminder time must be a valid time.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EditTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'author_name' => 'required|string|max:255',
            'author_role' => 'nullable|string|max:255',
            'author_company' => 'nullable|string|max:255',
            'content' => 'required|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
            'is_featured' => 'boolean',
        ];
    }
}

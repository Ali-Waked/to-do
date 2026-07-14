<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestimonialResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'author_name' => $this->author_name,
            'author_role' => $this->author_role,
            'author_company' => $this->author_company,
            'content' => $this->content,
            'rating' => $this->rating,
        ];
    }
}

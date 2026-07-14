<?php

namespace App\Observers;

use App\Models\Testimonial;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TestimonialObserver
{
    public function creating(Testimonial $testimonial): void
    {
        $testimonial->user_id = Auth::id();
        $testimonial->uuid = Str::uuid();
    }
}

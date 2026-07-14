<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddTestimonialRequest;
use App\Http\Requests\EditTestimonialRequest;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->get();

        $stats = [
            'total' => $testimonials->count(),
            'featured' => $testimonials->where('is_featured', true)->count(),
            'avgRating' => $testimonials->count() > 0
                ? round($testimonials->avg('rating'), 1)
                : 0,
        ];

        return Inertia::render('Testimonials/Index', [
            'testimonials' => $testimonials,
            'stats' => $stats,
        ]);
    }

    public function create()
    {
        return Inertia::render('Testimonials/Create');
    }

    public function store(AddTestimonialRequest $request): RedirectResponse
    {
        Testimonial::create($request->validated());

        return to_route('testimonials.index')->with('success', 'Testimonial created successfully');
    }

    public function edit(Testimonial $testimonial)
    {
        return Inertia::render('Testimonials/Edit', [
            'testimonial' => $testimonial,
        ]);
    }

    public function update(EditTestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update($request->validated());

        return to_route('testimonials.index')->with('success', 'Testimonial updated successfully');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return to_route('testimonials.index')->with('success', 'Testimonial deleted successfully');
    }
}

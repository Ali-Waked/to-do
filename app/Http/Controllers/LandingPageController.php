<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

class LandingPageController extends Controller
{
    public function __invoke(Request $request)
    {
        $stats = Cache::remember('landing_page_stats', now()->addMinutes(15), function () {
            return [
                'totalUsers' => User::count(),
                'completedTasks' => Task::completed()->count(),
                'avgRating' => Testimonial::query()->without('globalScopes')->avg('rating') ?? 0,
            ];
        });

        $testimonials = Testimonial::query()
            ->without('globalScopes')
            ->featured()
            ->inRandomOrder()
            ->limit(3)
            ->get()
            ->map(fn ($t) => [
                'author_name' => $t->author_name,
                'author_role' => $t->author_role,
                'author_company' => $t->author_company,
                'content' => $t->content,
                'rating' => $t->rating,
            ]);

        return Inertia::render('Welcome', [
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            'laravelVersion' => app()->version(),
            'appName' => config('app.name', 'Laravel'),
            'testimonials' => $testimonials,
            'stats' => [
                'teams' => $this->formatNumber($stats['totalUsers']),
                'tasksCompleted' => $this->formatNumber($stats['completedTasks']),
                'avgRating' => round($stats['avgRating'], 1),
            ],
        ]);
    }

    private function formatNumber(int $value): string
    {
        return match (true) {
            $value >= 1_000_000 => round($value / 1_000, 1) . 'M+',
            $value >= 1_000 => round($value / 1_000) . 'K+',
            default => number_format($value),
        };
    }
}

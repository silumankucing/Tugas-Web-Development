<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $portfolios = Portfolio::query()
            ->with('technologies')
            ->sort('newest')
            ->take(3)
            ->get();

        $blogs = Blog::query()
            ->with('category')
            ->sort('newest')
            ->take(3)
            ->get();

        $skills = Technology::query()
            ->withCount('portfolios')
            ->orderByDesc('portfolios_count')
            ->orderBy('name')
            ->get();

        $stats = [
            'portfolios' => Portfolio::query()->count(),
            'blogs' => Blog::query()->count(),
            'technologies' => Technology::query()->count(),
        ];

        return view('home', [
            'portfolios' => $portfolios,
            'blogs' => $blogs,
            'skills' => $skills,
            'stats' => $stats,
        ]);
    }
}

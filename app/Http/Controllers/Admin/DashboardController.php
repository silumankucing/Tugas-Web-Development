<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'portfolios' => Portfolio::query()->count(),
                'blogs' => Blog::query()->count(),
                'categories' => Category::query()->count(),
                'technologies' => Technology::query()->count(),
            ],
            'latestPortfolios' => Portfolio::query()
                ->with('technologies')
                ->sort('newest')
                ->take(5)
                ->get(),
            'latestBlogs' => Blog::query()
                ->with('category')
                ->sort('newest')
                ->take(5)
                ->get(),
        ]);
    }
}

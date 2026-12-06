<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $sort = $this->resolveSort((string) $request->query('sort', 'newest'));

        $blogs = Blog::query()
            ->with('category')
            ->search($search)
            ->sort($sort)
            ->paginate(6)
            ->withQueryString();

        return view('blog.index', [
            'blogs' => $blogs,
            'search' => $search,
            'sort' => $sort,
            'sortOptions' => Blog::SORT_OPTIONS,
        ]);
    }

    public function show(Blog $blog): View
    {
        $blog->load('category');

        $related = Blog::query()
            ->with('category')
            ->whereKeyNot($blog->getKey())
            ->where('category_id', $blog->category_id)
            ->sort('newest')
            ->take(3)
            ->get();

        return view('blog.show', [
            'blog' => $blog,
            'related' => $related,
        ]);
    }

    protected function resolveSort(string $sort): string
    {
        return array_key_exists($sort, Blog::SORT_OPTIONS) ? $sort : 'newest';
    }
}

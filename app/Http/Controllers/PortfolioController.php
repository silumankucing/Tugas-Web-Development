<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $sort = $this->resolveSort((string) $request->query('sort', 'newest'));

        $portfolios = Portfolio::query()
            ->with('technologies')
            ->search($search)
            ->sort($sort)
            ->paginate(6)
            ->withQueryString();

        return view('portfolios.index', [
            'portfolios' => $portfolios,
            'search' => $search,
            'sort' => $sort,
            'sortOptions' => Portfolio::SORT_OPTIONS,
        ]);
    }

    public function show(Portfolio $portfolio): View
    {
        return view('portfolios.show', [
            'portfolio' => $portfolio,
        ]);
    }

    protected function resolveSort(string $sort): string
    {
        return array_key_exists($sort, Portfolio::SORT_OPTIONS) ? $sort : 'newest';
    }
}

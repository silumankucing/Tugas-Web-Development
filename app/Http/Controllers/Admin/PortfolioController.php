<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PortfolioRequest;
use App\Models\Portfolio;
use App\Models\Technology;
use App\Support\ImageUploader;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Throwable;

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
            ->paginate(10)
            ->withQueryString();

        return view('admin.portfolios.index', [
            'portfolios' => $portfolios,
            'search' => $search,
            'sort' => $sort,
            'sortOptions' => Portfolio::SORT_OPTIONS,
        ]);
    }

    public function create(): View
    {
        return view('admin.portfolios.create', [
            'portfolio' => new Portfolio(['published_at' => now()]),
            'technologies' => Technology::query()->orderBy('name')->get(),
            'selectedTechnologies' => array_map('intval', (array) old('technologies', [])),
        ]);
    }

    public function store(PortfolioRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $uploader = new ImageUploader('portfolios');
        $storedImage = null;

        try {
            if ($request->hasFile('image')) {
                $storedImage = $uploader->store($request->file('image'));
                $data['image'] = $storedImage;
            }

            $portfolio = Portfolio::query()->create(Arr::except($data, ['technologies']));
            $portfolio->technologies()->sync($data['technologies']);
        } catch (Throwable $exception) {
            report($exception);

            $uploader->delete($storedImage);

            return back()
                ->withInput()
                ->with('error', 'Portofolio gagal ditambahkan. Silakan periksa kembali data Anda.');
        }

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', "Portofolio \"{$portfolio->title}\" berhasil ditambahkan.");
    }

    public function edit(Portfolio $portfolio): View
    {
        $portfolio->load('technologies');

        return view('admin.portfolios.edit', [
            'portfolio' => $portfolio,
            'technologies' => Technology::query()->orderBy('name')->get(),
            'selectedTechnologies' => array_map(
                'intval',
                (array) old('technologies', $portfolio->technologies->pluck('id')->all())
            ),
        ]);
    }

    public function update(PortfolioRequest $request, Portfolio $portfolio): RedirectResponse
    {
        $data = $request->validated();
        $uploader = new ImageUploader('portfolios');
        $oldImage = $portfolio->image;
        $newImage = null;

        try {
            if ($request->hasFile('image')) {
                $newImage = $uploader->store($request->file('image'));
                $data['image'] = $newImage;
            } else {
                unset($data['image']);
            }

            $portfolio->update(Arr::except($data, ['technologies']));
            $portfolio->technologies()->sync($data['technologies']);

            if ($newImage !== null) {
                $uploader->delete($oldImage);
            }
        } catch (Throwable $exception) {
            report($exception);

            $uploader->delete($newImage);

            return back()
                ->withInput()
                ->with('error', 'Portofolio gagal diperbarui. Silakan periksa kembali data Anda.');
        }

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', "Portofolio \"{$portfolio->title}\" berhasil diperbarui.");
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        try {
            $title = $portfolio->title;
            $image = $portfolio->image;

            $portfolio->delete();

            (new ImageUploader('portfolios'))->delete($image);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('admin.portfolios.index')
                ->with('error', 'Portofolio gagal dihapus. Silakan coba lagi.');
        }

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', "Portofolio \"{$title}\" berhasil dihapus.");
    }

    protected function resolveSort(string $sort): string
    {
        return array_key_exists($sort, Portfolio::SORT_OPTIONS) ? $sort : 'newest';
    }
}

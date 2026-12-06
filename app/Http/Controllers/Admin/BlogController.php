<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlogRequest;
use App\Models\Blog;
use App\Models\Category;
use App\Support\ImageUploader;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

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
            ->paginate(10)
            ->withQueryString();

        return view('admin.blogs.index', [
            'blogs' => $blogs,
            'search' => $search,
            'sort' => $sort,
            'sortOptions' => Blog::SORT_OPTIONS,
        ]);
    }

    public function create(): View
    {
        return view('admin.blogs.create', [
            'blog' => new Blog(['published_at' => now()]),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(BlogRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $uploader = new ImageUploader('blogs');
        $storedImage = null;

        try {
            if ($request->hasFile('cover_image')) {
                $storedImage = $uploader->store($request->file('cover_image'));
                $data['cover_image'] = $storedImage;
            }

            $blog = Blog::query()->create($data);
        } catch (Throwable $exception) {
            report($exception);

            $uploader->delete($storedImage);

            return back()
                ->withInput()
                ->with('error', 'Artikel gagal ditambahkan. Silakan periksa kembali data Anda.');
        }

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', "Artikel \"{$blog->title}\" berhasil ditambahkan.");
    }

    public function edit(Blog $blog): View
    {
        return view('admin.blogs.edit', [
            'blog' => $blog,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(BlogRequest $request, Blog $blog): RedirectResponse
    {
        $data = $request->validated();
        $uploader = new ImageUploader('blogs');
        $oldImage = $blog->cover_image;
        $newImage = null;

        try {
            if ($request->hasFile('cover_image')) {
                $newImage = $uploader->store($request->file('cover_image'));
                $data['cover_image'] = $newImage;
            } else {
                unset($data['cover_image']);
            }

            $blog->update($data);

            if ($newImage !== null) {
                $uploader->delete($oldImage);
            }
        } catch (Throwable $exception) {
            report($exception);

            $uploader->delete($newImage);

            return back()
                ->withInput()
                ->with('error', 'Artikel gagal diperbarui. Silakan periksa kembali data Anda.');
        }

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', "Artikel \"{$blog->title}\" berhasil diperbarui.");
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        try {
            $title = $blog->title;
            $cover = $blog->cover_image;

            $blog->delete();

            (new ImageUploader('blogs'))->delete($cover);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('admin.blogs.index')
                ->with('error', 'Artikel gagal dihapus. Silakan coba lagi.');
        }

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', "Artikel \"{$title}\" berhasil dihapus.");
    }

    protected function resolveSort(string $sort): string
    {
        return array_key_exists($sort, Blog::SORT_OPTIONS) ? $sort : 'newest';
    }
}

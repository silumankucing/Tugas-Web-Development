@extends('layouts.admin')

@section('title', 'Blog')
@section('eyebrow', 'Pengelolaan Data')
@section('heading', 'Artikel Blog')

@section('actions')
    <a class="btn btn-primary btn-sm" href="{{ route('admin.blogs.create') }}">
        <x-icon name="plus" :size="16" /> Tambah Artikel
    </a>
@endsection

@section('content')
    <div class="panel">
        <div class="panel-toolbar">
            <form class="filter-bar filter-bar-admin" method="GET" action="{{ route('admin.blogs.index') }}" role="search">
                <div class="field field-search">
                    <x-icon name="search" :size="16" />
                    <input type="search" name="search" value="{{ $search }}" maxlength="100"
                        placeholder="Cari artikel atau kategori..." aria-label="Cari artikel">
                </div>

                <div class="field field-select">
                    <x-icon name="sort" :size="16" />
                    <select name="sort" aria-label="Urutkan artikel">
                        @foreach ($sortOptions as $value => $label)
                            <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <button class="btn btn-primary btn-sm" type="submit">Terapkan</button>

                @if ($search !== '' || $sort !== 'newest')
                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.blogs.index') }}">Reset</a>
                @endif
            </form>

            <p class="toolbar-meta">Total: <strong>{{ $blogs->total() }}</strong> data</p>
        </div>

        @if ($blogs->isEmpty())
            <x-empty-state
                title="Belum ada artikel"
                message="Tambahkan artikel pertama Anda agar halaman blog tidak kosong."
                icon="book"
                :action="route('admin.blogs.create')"
                action-label="Tambah artikel"
            />
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Artikel</th>
                            <th>Kategori</th>
                            <th>Tanggal Publikasi</th>
                            <th class="table-actions-col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($blogs as $blog)
                            <tr>
                                <td>
                                    <div class="table-main">
                                        <span class="table-thumb">
                                            @if ($url = \App\Support\Media::url($blog->cover_image))
                                                <img src="{{ $url }}" alt="" loading="lazy">
                                            @else
                                                {{ mb_strtoupper(mb_substr($blog->title, 0, 1)) }}
                                            @endif
                                        </span>
                                        <div class="table-text">
                                            <strong>{{ $blog->title }}</strong>
                                            <code>{{ $blog->slug }}</code>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="pill pill-sm">{{ $blog->category?->name ?? 'Tanpa kategori' }}</span>
                                </td>
                                <td>
                                    <span class="table-meta">
                                        {{ $blog->published_at?->translatedFormat('d M Y, H:i') ?? 'Belum dipublikasikan' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a class="icon-btn" href="{{ route('blog.show', $blog) }}"
                                            target="_blank" rel="noopener" aria-label="Lihat {{ $blog->title }}">
                                            <x-icon name="eye" :size="16" />
                                        </a>

                                        <a class="icon-btn" href="{{ route('admin.blogs.edit', $blog) }}"
                                            aria-label="Edit {{ $blog->title }}">
                                            <x-icon name="pencil" :size="16" />
                                        </a>

                                        <form class="inline-form" method="POST"
                                            action="{{ route('admin.blogs.destroy', $blog) }}"
                                            data-delete-form data-title="{{ $blog->title }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="icon-btn icon-btn-danger" type="submit"
                                                aria-label="Hapus {{ $blog->title }}">
                                                <x-icon name="trash" :size="16" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $blogs->links() }}
        @endif
    </div>
@endsection

@extends('layouts.public')

@section('title', 'Blog — '.config('site.name'))
@section('meta_description', 'Artikel dan catatan seputar pengembangan web oleh '.config('site.name').'.')

@section('content')
    <section class="section section-tight">
        <div class="container">
            <form class="filter-bar" method="GET" action="{{ route('blog.index') }}" role="search">
                <div class="field field-search">
                    <x-icon name="search" :size="18" />
                    <input type="search" name="search" value="{{ $search }}" maxlength="100"
                        placeholder="Cari judul artikel, isi, atau kategori..." aria-label="Cari artikel">
                </div>

                <div class="field field-select">
                    <x-icon name="sort" :size="18" />
                    <select name="sort" aria-label="Urutkan artikel">
                        @foreach ($sortOptions as $value => $label)
                            <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-actions">
                    <button class="btn btn-primary" type="submit">
                        <x-icon name="search" :size="16" /> Terapkan
                    </button>

                    @if ($search !== '' || $sort !== 'newest')
                        <a class="btn btn-ghost" href="{{ route('blog.index') }}">
                            <x-icon name="x" :size="16" /> Reset
                        </a>
                    @endif
                </div>
            </form>

            @if ($search !== '')
                <p class="result-note">
                    Menampilkan <strong>{{ $blogs->total() }}</strong> hasil untuk
                    &ldquo;{{ $search }}&rdquo;.
                </p>
            @endif

            @if ($blogs->isEmpty())
                <x-empty-state
                    title="Artikel tidak ditemukan"
                    message="Tidak ada artikel yang cocok dengan pencarian Anda. Coba kata kunci lain atau reset filter."
                    icon="search"
                    :action="route('blog.index')"
                    action-label="Reset pencarian"
                />
            @else
                <div class="card-grid">
                    @foreach ($blogs as $blog)
                        <x-blog-card :blog="$blog" />
                    @endforeach
                </div>

                {{ $blogs->links() }}
            @endif
        </div>
    </section>
@endsection

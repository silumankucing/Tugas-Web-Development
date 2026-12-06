@extends('layouts.admin')

@section('title', 'Dashboard')
@section('eyebrow', 'Ringkasan Data')
@section('heading', 'Dashboard')

@section('actions')
    <a class="btn btn-primary btn-sm" href="{{ route('admin.portfolios.create') }}">
        <x-icon name="plus" :size="16" /> Portofolio
    </a>
    <a class="btn btn-ghost btn-sm" href="{{ route('admin.blogs.create') }}">
        <x-icon name="plus" :size="16" /> Artikel
    </a>
@endsection

@section('content')
    <div class="stat-grid">
        <a class="stat-card" href="{{ route('admin.portfolios.index') }}">
            <span class="stat-icon"><x-icon name="briefcase" :size="20" /></span>
            <strong>{{ $counts['portfolios'] }}</strong>
            <span class="stat-label">Portofolio</span>
            <span class="stat-link">Kelola <x-icon name="arrow-right" :size="14" /></span>
        </a>

        <a class="stat-card" href="{{ route('admin.blogs.index') }}">
            <span class="stat-icon"><x-icon name="book" :size="20" /></span>
            <strong>{{ $counts['blogs'] }}</strong>
            <span class="stat-label">Artikel Blog</span>
            <span class="stat-link">Kelola <x-icon name="arrow-right" :size="14" /></span>
        </a>

        <div class="stat-card stat-card-static">
            <span class="stat-icon"><x-icon name="folder" :size="20" /></span>
            <strong>{{ $counts['categories'] }}</strong>
            <span class="stat-label">Kategori</span>
            <span class="stat-link">Data master</span>
        </div>

        <div class="stat-card stat-card-static">
            <span class="stat-icon"><x-icon name="layers" :size="20" /></span>
            <strong>{{ $counts['technologies'] }}</strong>
            <span class="stat-label">Teknologi</span>
            <span class="stat-link">Data master</span>
        </div>
    </div>

    <div class="panel-grid">
        <section class="panel">
            <header class="panel-head">
                <div>
                    <h2>Portofolio terbaru</h2>
                    <p>Lima portofolio dengan tanggal publikasi terbaru.</p>
                </div>
                <a class="link-more" href="{{ route('admin.portfolios.index') }}">
                    Lihat semua <x-icon name="arrow-right" :size="14" />
                </a>
            </header>

            @if ($latestPortfolios->isEmpty())
                <p class="panel-empty">Belum ada data portofolio.</p>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Portofolio</th>
                                <th>Teknologi</th>
                                <th>Publikasi</th>
                                <th class="table-actions-col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($latestPortfolios as $portfolio)
                                <tr>
                                    <td>
                                        <div class="table-main">
                                            <span class="table-thumb">
                                                @if ($url = \App\Support\Media::url($portfolio->image))
                                                    <img src="{{ $url }}" alt="" loading="lazy">
                                                @else
                                                    {{ mb_strtoupper(mb_substr($portfolio->title, 0, 1)) }}
                                                @endif
                                            </span>
                                            <div class="table-text">
                                                <strong>{{ $portfolio->title }}</strong>
                                                <code>{{ $portfolio->slug }}</code>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="table-meta">{{ $portfolio->technologies->count() }} teknologi</span>
                                    </td>
                                    <td>
                                        <span class="table-meta">
                                            {{ $portfolio->published_at?->translatedFormat('d M Y') ?? 'Draft' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a class="icon-btn" href="{{ route('portfolios.show', $portfolio) }}"
                                                target="_blank" rel="noopener" aria-label="Lihat {{ $portfolio->title }}">
                                                <x-icon name="eye" :size="16" />
                                            </a>
                                            <a class="icon-btn" href="{{ route('admin.portfolios.edit', $portfolio) }}"
                                                aria-label="Edit {{ $portfolio->title }}">
                                                <x-icon name="pencil" :size="16" />
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
        <section class="panel">
            <header class="panel-head">
                <div>
                    <h2>Artikel terbaru</h2>
                    <p>Lima artikel blog dengan tanggal publikasi terbaru.</p>
                </div>
                <a class="link-more" href="{{ route('admin.blogs.index') }}">
                    Lihat semua <x-icon name="arrow-right" :size="14" />
                </a>
            </header>

            @if ($latestBlogs->isEmpty())
                <p class="panel-empty">Belum ada data artikel.</p>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Artikel</th>
                                <th>Kategori</th>
                                <th class="table-actions-col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($latestBlogs as $blog)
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
                                    <td><span class="table-meta">{{ $blog->category?->name ?? '-' }}</span></td>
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
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection

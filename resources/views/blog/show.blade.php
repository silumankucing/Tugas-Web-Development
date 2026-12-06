@extends('layouts.public')

@section('title', $blog->title.' — Blog '.config('site.name'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($blog->content), 150))

@section('content')
    @php
        $coverUrl = \App\Support\Media::url($blog->cover_image);
        $initial = mb_strtoupper(mb_substr($blog->title, 0, 1));
    @endphp

    <section class="page-hero page-hero-compact">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span class="sep">/</span>
                <a href="{{ route('blog.index') }}">Blog</a>
                <span class="sep">/</span>
                <span aria-current="page">{{ $blog->title }}</span>
            </nav>

            @if ($blog->category)
                <a class="pill pill-link" href="{{ route('blog.index', ['search' => $blog->category->name]) }}">
                    <x-icon name="folder" :size="14" /> {{ $blog->category->name }}
                </a>
            @endif

            <h1>{{ $blog->title }}</h1>

            <div class="meta-row">
                <span class="meta-item">
                    <x-icon name="calendar" :size="15" />
                    {{ $blog->published_at?->translatedFormat('d F Y') ?? 'Belum dipublikasikan' }}
                </span>
                <span class="meta-item">
                    <x-icon name="user" :size="15" />
                    {{ config('site.name') }}
                </span>
            </div>
        </div>
    </section>

    <section class="section section-tight">
        <div class="container detail-single">
            <article class="detail-main">
                <figure class="detail-media">
                    @if ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="Gambar sampul {{ $blog->title }}">
                    @else
                        <span class="media-placeholder media-placeholder-wide" aria-hidden="true">
                            <span class="media-initial">{{ $initial }}</span>
                            <span class="media-caption">{{ $blog->category?->name ?? 'Artikel Blog' }}</span>
                        </span>
                    @endif
                </figure>

                <div class="detail-section">
                    <div class="prose">
                        {!! nl2br(e($blog->content)) !!}
                    </div>
                </div>

                <div class="detail-footer detail-footer-center">
                    <a class="btn btn-ghost btn-sm" href="{{ route('blog.index') }}">
                        <x-icon name="chevron-left" :size="16" /> Semua artikel
                    </a>
                </div>
            </article>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="section section-muted">
            <div class="container">
                <x-section-heading
                    eyebrow="Baca juga"
                    title="Artikel lain di kategori {{ $blog->category?->name }}"
                    description="Tulisan lain yang mungkin Anda sukai."
                    :link="route('blog.index')"
                    link-label="Semua artikel"
                />

                <div class="card-grid">
                    @foreach ($related as $blog)
                        <x-blog-card :blog="$blog" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

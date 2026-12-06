@props(['blog'])

@php
    $coverUrl = \App\Support\Media::url($blog->cover_image);
    $initial = mb_strtoupper(mb_substr($blog->title, 0, 1));
@endphp

<article class="card blog-card">
    <a class="card-media card-media-blog" href="{{ route('blog.show', $blog) }}" aria-label="Baca artikel {{ $blog->title }}">
        @if ($coverUrl)
            <img src="{{ $coverUrl }}" alt="Gambar sampul {{ $blog->title }}" loading="lazy">
        @else
            <span class="media-placeholder media-placeholder-blog" aria-hidden="true">
                <span class="media-initial">{{ $initial }}</span>
                <span class="media-caption">{{ $blog->category?->name ?? 'Artikel' }}</span>
            </span>
        @endif

        @if ($blog->category)
            <span class="media-badge media-badge-category">{{ $blog->category->name }}</span>
        @endif
    </a>

    <div class="card-body">
        <div class="meta-row">
            <span class="meta-item">
                <x-icon name="calendar" :size="14" />
                {{ $blog->published_at?->translatedFormat('d M Y') ?? 'Draft' }}
            </span>
        </div>

        <h3 class="card-title">
            <a href="{{ route('blog.show', $blog) }}">{{ $blog->title }}</a>
        </h3>

        <p class="card-text">{{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 130) }}</p>

        <a class="card-link" href="{{ route('blog.show', $blog) }}">
            Baca artikel <x-icon name="arrow-right" :size="16" />
        </a>
    </div>
</article>

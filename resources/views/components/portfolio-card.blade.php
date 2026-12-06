@props(['portfolio'])

@php
    $imageUrl = \App\Support\Media::url($portfolio->image);
    $initial = mb_strtoupper(mb_substr($portfolio->title, 0, 1));
@endphp

<article class="card portfolio-card">
    <a class="card-media" href="{{ route('portfolios.show', $portfolio) }}" aria-label="Lihat detail {{ $portfolio->title }}">
        @if ($imageUrl)
            <img src="{{ $imageUrl }}" alt="Gambar portofolio {{ $portfolio->title }}" loading="lazy">
        @else
            <span class="media-placeholder" aria-hidden="true">
                <span class="media-initial">{{ $initial }}</span>
                <span class="media-caption">Portofolio</span>
            </span>
        @endif

        <span class="media-badge">
            <x-icon name="calendar" :size="14" />
            {{ $portfolio->published_at?->translatedFormat('M Y') ?? 'Draft' }}
        </span>
    </a>

    <div class="card-body">
        <h3 class="card-title">
            <a href="{{ route('portfolios.show', $portfolio) }}">{{ $portfolio->title }}</a>
        </h3>
        <p class="card-text">{{ \Illuminate\Support\Str::limit(strip_tags($portfolio->description), 120) }}</p>

        @if ($portfolio->technologies->isNotEmpty())
            <div class="tag-list">
                @foreach ($portfolio->technologies as $technology)
                    <span class="tag" style="--tag-color: {{ $technology->color }}">{{ $technology->name }}</span>
                @endforeach
            </div>
        @endif

        <a class="card-link" href="{{ route('portfolios.show', $portfolio) }}">
            Lihat detail <x-icon name="arrow-right" :size="16" />
        </a>
    </div>
</article>

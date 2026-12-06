@props(['eyebrow' => null, 'title', 'description' => null, 'link' => null, 'linkLabel' => 'Lihat semua'])

<div class="section-heading">
    <div class="section-heading-text">
        @if ($eyebrow)
            <p class="eyebrow">{{ $eyebrow }}</p>
        @endif

        <h2>{{ $title }}</h2>

        @if ($description)
            <p class="section-description">{{ $description }}</p>
        @endif
    </div>

    @if ($link)
        <a class="btn btn-ghost btn-sm" href="{{ $link }}">
            {{ $linkLabel }} <x-icon name="arrow-right" :size="16" />
        </a>
    @endif
</div>

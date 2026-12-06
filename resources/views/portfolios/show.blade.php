@extends('layouts.public')

@section('title', $portfolio->title.' — Portofolio '.config('site.name'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($portfolio->description), 150))

@section('content')
    @php
        $imageUrl = \App\Support\Media::url($portfolio->image);
        $initial = mb_strtoupper(mb_substr($portfolio->title, 0, 1));
    @endphp

    <section class="section section-tight">
        <div class="container">
            <article class="detail-main">
                <figure class="detail-media">
                    @if ($imageUrl)
                        <img src="{{ $imageUrl }}" alt="Gambar portofolio {{ $portfolio->title }}">
                    @else
                        <span class="media-placeholder media-placeholder-wide" aria-hidden="true">
                            <span class="media-initial">{{ $initial }}</span>
                            <span class="media-caption">{{ $portfolio->title }}</span>
                        </span>
                    @endif
                </figure>

                <div class="detail-section">
                    <h2>Deskripsi proyek</h2>
                    <div class="prose">
                        {!! nl2br(e($portfolio->description)) !!}
                    </div>
                </div>

                <div class="detail-footer">
                    <a class="btn btn-ghost btn-sm" href="{{ route('portfolios.index') }}">
                        <x-icon name="chevron-left" :size="16" /> Semua portofolio
                    </a>

                    <a class="btn btn-primary btn-sm"
                        href="mailto:{{ config('site.email') }}?subject={{ urlencode('Diskusi proyek: '.$portfolio->title) }}">
                        <x-icon name="mail" :size="16" /> Diskusikan proyek ini
                    </a>
                </div>
            </article>
        </div>
    </section>
@endsection

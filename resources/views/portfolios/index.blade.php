@extends('layouts.public')

@section('title', 'Portofolio — '.config('site.name'))
@section('meta_description', 'Kumpulan proyek yang pernah dikerjakan oleh '.config('site.name').'.')

@section('content')
    <section class="section section-tight">
        <div class="container">
            <form class="filter-bar" method="GET" action="{{ route('portfolios.index') }}" role="search">
                <div class="field field-search">
                    <x-icon name="search" :size="18" />
                    <input type="search" name="search" value="{{ $search }}" maxlength="100"
                        placeholder="Cari judul, deskripsi, atau teknologi..." aria-label="Cari portofolio">
                </div>

                <div class="field field-select">
                    <x-icon name="sort" :size="18" />
                    <select name="sort" aria-label="Urutkan portofolio">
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
                        <a class="btn btn-ghost" href="{{ route('portfolios.index') }}">
                            <x-icon name="x" :size="16" /> Reset
                        </a>
                    @endif
                </div>
            </form>

            @if ($search !== '')
                <p class="result-note">
                    Menampilkan <strong>{{ $portfolios->total() }}</strong> hasil untuk
                    &ldquo;{{ $search }}&rdquo;.
                </p>
            @endif

            @if ($portfolios->isEmpty())
                <x-empty-state
                    title="Portofolio tidak ditemukan"
                    message="Tidak ada portofolio yang cocok dengan pencarian Anda. Coba kata kunci lain atau reset filter."
                    icon="search"
                    :action="route('portfolios.index')"
                    action-label="Reset pencarian"
                />
            @else
                <div class="card-grid">
                    @foreach ($portfolios as $portfolio)
                        <x-portfolio-card :portfolio="$portfolio" />
                    @endforeach
                </div>

                {{ $portfolios->links() }}
            @endif
        </div>
    </section>
@endsection

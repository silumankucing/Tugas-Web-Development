@extends('layouts.public')

@section('title', config('site.name').' — '.config('site.role'))
@section('meta_description', config('site.bio'))

@section('content')
    <section class="section biodata">
        <div class="container">
            <h1 class="biodata-name">{{ config('site.name') }}</h1>
            <p class="biodata-text">{{ config('site.bio') }}</p>
        </div>
    </section>

    <section class="section section-muted">
        <div class="container">
            @if ($portfolios->isEmpty())
                <x-empty-state
                    title="Belum ada portofolio"
                    message="Tambahkan data portofolio melalui halaman pengelolaan untuk menampilkannya di sini."
                    icon="briefcase"
                    :action="route('admin.portfolios.create')"
                    action-label="Tambah portofolio"
                />
            @else
                <div class="card-grid">
                    @foreach ($portfolios as $portfolio)
                        <x-portfolio-card :portfolio="$portfolio" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="section">
        <div class="container">
            @if ($blogs->isEmpty())
                <x-empty-state
                    title="Belum ada artikel"
                    message="Artikel blog akan muncul di sini setelah ditambahkan melalui halaman pengelolaan."
                    icon="book"
                    :action="route('admin.blogs.create')"
                    action-label="Tambah artikel"
                />
            @else
                <div class="card-grid">
                    @foreach ($blogs as $blog)
                        <x-blog-card :blog="$blog" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection

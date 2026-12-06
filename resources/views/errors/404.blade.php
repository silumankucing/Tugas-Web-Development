@extends('layouts.public')

@section('title', 'Halaman tidak ditemukan — '.config('site.name'))

@section('content')
    <section class="page-hero page-hero-compact">
        <div class="container">
            <p class="eyebrow">404</p>
            <h1>Halaman tidak ditemukan</h1>
            <p class="page-lead">
                Data yang Anda cari mungkin sudah dihapus, dipindahkan, atau alamatnya salah.
            </p>

            <div class="hero-actions">
                <a class="btn btn-primary" href="{{ route('home') }}">
                    <x-icon name="home" :size="18" /> Kembali ke beranda
                </a>
                <a class="btn btn-ghost" href="{{ route('portfolios.index') }}">
                    <x-icon name="grid" :size="18" /> Lihat portofolio
                </a>
            </div>
        </div>
    </section>
@endsection

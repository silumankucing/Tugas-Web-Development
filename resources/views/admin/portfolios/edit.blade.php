@extends('layouts.admin')

@section('title', 'Edit Portofolio')
@section('eyebrow', 'Portofolio / Edit')
@section('heading', 'Edit Portofolio')

@section('actions')
    <a class="btn btn-ghost btn-sm" href="{{ route('admin.portfolios.index') }}">
        <x-icon name="chevron-left" :size="16" /> Kembali
    </a>
    <a class="btn btn-primary btn-sm" href="{{ route('portfolios.show', $portfolio) }}" target="_blank" rel="noopener">
        <x-icon name="eye" :size="16" /> Lihat di Website
    </a>
@endsection

@section('content')
    <form class="panel form-panel" method="POST" action="{{ route('admin.portfolios.update', $portfolio) }}"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.portfolios._form', [
            'portfolio' => $portfolio,
            'technologies' => $technologies,
            'selectedTechnologies' => $selectedTechnologies,
        ])
    </form>

    <section class="panel danger-zone">
        <div class="danger-zone-text">
            <h2>Hapus portofolio</h2>
            <p>
                Portofolio <strong>{{ $portfolio->title }}</strong> akan dihapus permanen beserta gambar
                dan relasi teknologinya. Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.portfolios.destroy', $portfolio) }}"
            data-delete-form data-title="{{ $portfolio->title }}">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" type="submit">
                <x-icon name="trash" :size="16" /> Hapus Portofolio
            </button>
        </form>
    </section>
@endsection

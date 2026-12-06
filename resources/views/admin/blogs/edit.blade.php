@extends('layouts.admin')

@section('title', 'Edit Artikel')
@section('eyebrow', 'Blog / Edit')
@section('heading', 'Edit Artikel')

@section('actions')
    <a class="btn btn-ghost btn-sm" href="{{ route('admin.blogs.index') }}">
        <x-icon name="chevron-left" :size="16" /> Kembali
    </a>
    <a class="btn btn-primary btn-sm" href="{{ route('blog.show', $blog) }}" target="_blank" rel="noopener">
        <x-icon name="eye" :size="16" /> Lihat di Website
    </a>
@endsection

@section('content')
    <form class="panel form-panel" method="POST" action="{{ route('admin.blogs.update', $blog) }}"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.blogs._form', [
            'blog' => $blog,
            'categories' => $categories,
        ])
    </form>

    <section class="panel danger-zone">
        <div class="danger-zone-text">
            <h2>Hapus artikel</h2>
            <p>
                Artikel <strong>{{ $blog->title }}</strong> akan dihapus permanen beserta gambar
                sampulnya. Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}"
            data-delete-form data-title="{{ $blog->title }}">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" type="submit">
                <x-icon name="trash" :size="16" /> Hapus Artikel
            </button>
        </form>
    </section>
@endsection

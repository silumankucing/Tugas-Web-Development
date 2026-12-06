@extends('layouts.admin')

@section('title', 'Tambah Artikel')
@section('eyebrow', 'Blog / Baru')
@section('heading', 'Tambah Artikel')

@section('actions')
    <a class="btn btn-ghost btn-sm" href="{{ route('admin.blogs.index') }}">
        <x-icon name="chevron-left" :size="16" /> Kembali
    </a>
@endsection

@section('content')
    <form class="panel form-panel" method="POST" action="{{ route('admin.blogs.store') }}"
        enctype="multipart/form-data">
        @csrf

        @include('admin.blogs._form', [
            'blog' => $blog,
            'categories' => $categories,
        ])
    </form>
@endsection

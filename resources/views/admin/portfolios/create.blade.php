@extends('layouts.admin')

@section('title', 'Tambah Portofolio')
@section('eyebrow', 'Portofolio / Baru')
@section('heading', 'Tambah Portofolio')

@section('actions')
    <a class="btn btn-ghost btn-sm" href="{{ route('admin.portfolios.index') }}">
        <x-icon name="chevron-left" :size="16" /> Kembali
    </a>
@endsection

@section('content')
    <form class="panel form-panel" method="POST" action="{{ route('admin.portfolios.store') }}"
        enctype="multipart/form-data">
        @csrf

        @include('admin.portfolios._form', [
            'portfolio' => $portfolio,
            'technologies' => $technologies,
            'selectedTechnologies' => $selectedTechnologies,
        ])
    </form>
@endsection

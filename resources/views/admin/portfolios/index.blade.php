@extends('layouts.admin')

@section('title', 'Portofolio')
@section('eyebrow', 'Pengelolaan Data')
@section('heading', 'Portofolio')

@section('actions')
    <a class="btn btn-primary btn-sm" href="{{ route('admin.portfolios.create') }}">
        <x-icon name="plus" :size="16" /> Tambah Portofolio
    </a>
@endsection

@section('content')
    <div class="panel">
        <div class="panel-toolbar">
            <form class="filter-bar filter-bar-admin" method="GET" action="{{ route('admin.portfolios.index') }}" role="search">
                <div class="field field-search">
                    <x-icon name="search" :size="16" />
                    <input type="search" name="search" value="{{ $search }}" maxlength="100"
                        placeholder="Cari portofolio..." aria-label="Cari portofolio">
                </div>

                <div class="field field-select">
                    <x-icon name="sort" :size="16" />
                    <select name="sort" aria-label="Urutkan portofolio">
                        @foreach ($sortOptions as $value => $label)
                            <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <button class="btn btn-primary btn-sm" type="submit">Terapkan</button>

                @if ($search !== '' || $sort !== 'newest')
                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.portfolios.index') }}">Reset</a>
                @endif
            </form>

            <p class="toolbar-meta">Total: <strong>{{ $portfolios->total() }}</strong> data</p>
        </div>

        @if ($portfolios->isEmpty())
            <x-empty-state
                title="Belum ada portofolio"
                message="Tambahkan portofolio pertama Anda untuk ditampilkan pada halaman publik."
                icon="briefcase"
                :action="route('admin.portfolios.create')"
                action-label="Tambah portofolio"
            />
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Portofolio</th>
                            <th>Teknologi</th>
                            <th>Tanggal Publikasi</th>
                            <th class="table-actions-col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($portfolios as $portfolio)
                            <tr>
                                <td>
                                    <div class="table-main">
                                        <span class="table-thumb">
                                            @if ($url = \App\Support\Media::url($portfolio->image))
                                                <img src="{{ $url }}" alt="" loading="lazy">
                                            @else
                                                {{ mb_strtoupper(mb_substr($portfolio->title, 0, 1)) }}
                                            @endif
                                        </span>
                                        <div class="table-text">
                                            <strong>{{ $portfolio->title }}</strong>
                                            <code>{{ $portfolio->slug }}</code>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="tag-list tag-list-sm">
                                        @foreach ($portfolio->technologies->take(3) as $technology)
                                            <span class="tag" style="--tag-color: {{ $technology->color }}">
                                                {{ $technology->name }}
                                            </span>
                                        @endforeach

                                        @if ($portfolio->technologies->count() > 3)
                                            <span class="tag tag-more">+{{ $portfolio->technologies->count() - 3 }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="table-meta">
                                        {{ $portfolio->published_at?->translatedFormat('d M Y, H:i') ?? 'Belum dipublikasikan' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a class="icon-btn" href="{{ route('portfolios.show', $portfolio) }}"
                                            target="_blank" rel="noopener" aria-label="Lihat {{ $portfolio->title }}">
                                            <x-icon name="eye" :size="16" />
                                        </a>

                                        <a class="icon-btn" href="{{ route('admin.portfolios.edit', $portfolio) }}"
                                            aria-label="Edit {{ $portfolio->title }}">
                                            <x-icon name="pencil" :size="16" />
                                        </a>

                                        <form class="inline-form" method="POST"
                                            action="{{ route('admin.portfolios.destroy', $portfolio) }}"
                                            data-delete-form data-title="{{ $portfolio->title }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="icon-btn icon-btn-danger" type="submit"
                                                aria-label="Hapus {{ $portfolio->title }}">
                                                <x-icon name="trash" :size="16" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $portfolios->links() }}
        @endif
    </div>
@endsection

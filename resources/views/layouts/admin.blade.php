<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1120">

    <title>@yield('title', 'Pengelolaan').' — '.config('site.name')</title>
    <meta name="robots" content="noindex">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar" id="admin-sidebar" aria-label="Navigasi pengelolaan">
            <div class="admin-sidebar-head">
                <a class="brand brand-admin" href="{{ route('admin.dashboard') }}">
                    <span class="brand-mark">
                        {{ collect(explode(' ', config('site.name')))->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}
                    </span>
                    <span class="brand-text">
                        <strong>Panel Kelola</strong>
                        <small>{{ config('site.name') }}</small>
                    </span>
                </a>

                <button type="button" class="icon-btn sidebar-close" data-sidebar-close aria-label="Tutup menu">
                    <x-icon name="x" :size="18" />
                </button>
            </div>

            <nav class="admin-nav">
                <span class="admin-nav-label">Utama</span>
                <a href="{{ route('admin.dashboard') }}" @class(['admin-nav-link', 'is-active' => request()->routeIs('admin.dashboard')])>
                    <x-icon name="dashboard" :size="18" /> Dashboard
                </a>
                <a href="{{ route('admin.portfolios.index') }}" @class(['admin-nav-link', 'is-active' => request()->routeIs('admin.portfolios.*')])>
                    <x-icon name="briefcase" :size="18" /> Portofolio
                </a>
                <a href="{{ route('admin.blogs.index') }}" @class(['admin-nav-link', 'is-active' => request()->routeIs('admin.blogs.*')])>
                    <x-icon name="book" :size="18" /> Blog
                </a>

                <span class="admin-nav-label">Halaman Publik</span>
                <a href="{{ route('home') }}" class="admin-nav-link" target="_blank" rel="noopener">
                    <x-icon name="home" :size="18" /> Beranda
                </a>
                <a href="{{ route('portfolios.index') }}" class="admin-nav-link" target="_blank" rel="noopener">
                    <x-icon name="grid" :size="18" /> Daftar Portofolio
                </a>
                <a href="{{ route('blog.index') }}" class="admin-nav-link" target="_blank" rel="noopener">
                    <x-icon name="book" :size="18" /> Daftar Artikel
                </a>
            </nav>

            <div class="admin-sidebar-foot">
                <p>Laravel {{ \Illuminate\Foundation\Application::VERSION }} &middot; MySQL</p>
                <a href="{{ route('home') }}">Kembali ke website <x-icon name="arrow-up-right" :size="14" /></a>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <button type="button" class="icon-btn sidebar-toggle" data-sidebar-toggle
                    aria-controls="admin-sidebar" aria-expanded="false" aria-label="Buka menu pengelolaan">
                    <x-icon name="menu" :size="20" />
                </button>

                <div class="admin-heading">
                    <p class="eyebrow">@yield('eyebrow', 'Pengelolaan Data')</p>
                    <h1>@yield('heading', 'Dashboard')</h1>
                </div>

                <div class="admin-topbar-actions">
                    @yield('actions')
                    <a class="btn btn-ghost btn-sm" href="{{ route('home') }}" target="_blank" rel="noopener">
                        <x-icon name="external-link" :size="16" /> Lihat Website
                    </a>
                </div>
            </header>

            <main class="admin-content">
                @yield('content')
            </main>
        </div>
    </div>

    <div class="sidebar-backdrop" data-sidebar-close hidden></div>

    <x-flash />

    <div class="modal" id="delete-modal" aria-hidden="true">
        <div class="modal-backdrop" data-modal-close></div>
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
            <span class="modal-icon"><x-icon name="trash" :size="24" /></span>
            <h2 id="delete-modal-title">Hapus data ini?</h2>
            <p id="delete-modal-text">Data yang sudah dihapus tidak dapat dikembalikan.</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-ghost" data-modal-close>Batal</button>
                <button type="button" class="btn btn-danger" data-modal-confirm>Ya, hapus</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>

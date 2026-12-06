<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1120">

    <title>@yield('title', config('site.name').' — '.config('site.role'))</title>
    <meta name="description" content="@yield('meta_description', config('site.tagline'))">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css').'?v='.filemtime(public_path('css/app.css')) }}">
</head>
<body class="site-body">
    <a class="skip-link" href="#konten">Lewati ke konten utama</a>

    <header class="site-header" data-header>
        <div class="container header-inner">
            <nav class="site-nav" id="site-nav" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" @class(['nav-link', 'is-active' => request()->routeIs('home')])>Beranda</a>
                <a href="{{ route('portfolios.index') }}" @class(['nav-link', 'is-active' => request()->routeIs('portfolios.*')])>Portofolio</a>
                <a href="{{ route('blog.index') }}" @class(['nav-link', 'is-active' => request()->routeIs('blog.*')])>Blog</a>
            </nav>

            <div class="header-actions">
                <button class="nav-toggle" type="button" data-nav-toggle aria-controls="site-nav"
                    aria-expanded="false" aria-label="Buka menu navigasi">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    <main id="konten">
        @yield('content')
    </main>

    <footer class="site-footer-bar">
        <div class="container">
            <div class="footer-bar-inner">
                <p class="footer-copy">&copy; 2026 {{ config('site.name') }}</p>

                <a class="footer-admin-link" href="{{ route('admin.dashboard') }}">
                    Kelola <x-icon name="external-link" :size="14" />
                </a>
            </div>
        </div>
    </footer>

    <x-flash />

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>

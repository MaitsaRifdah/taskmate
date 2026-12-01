<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TaskMate')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=bricolage-grotesque:700,800">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/taskmate-ui.css') }}?v={{ @filemtime(public_path('css/taskmate-ui.css')) }}">

    <style>
        .tm-nav a.tm-wordmark,
        .tm-nav .tm-nav__links a,
        .tm-nav .tm-logout { color: #fff !important; }
    </style>
</head>
<body class="tm-app">
    <header class="tm-nav">
        <div class="container tm-nav__inner">
            <a class="tm-wordmark" href="{{ auth()->check() ? route('dashboard') : url('/') }}">
                <span class="tm-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                </span>
                TaskMate
            </a>

            @auth
                <nav class="tm-nav__links" aria-label="Navigasi utama">
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}">Dashboard</a>
                    <a href="{{ route('tugas.index') }}" class="{{ request()->routeIs('tugas.*') ? 'is-active' : '' }}">Tugas</a>
                </nav>
                <div class="tm-nav__user">
                    <span class="tm-avatar" title="{{ auth()->user()->name }}">{{ strtoupper(mb_substr(auth()->user()->name ?: auth()->user()->email, 0, 1)) }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="tm-logout">Keluar</button>
                    </form>
                </div>
            @else
                <nav class="tm-nav__links tm-nav__links--end" aria-label="Navigasi tamu">
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}">Daftar</a>
                </nav>
            @endauth
        </div>
    </header>

    <main>@yield('content')</main>
</body>
</html>
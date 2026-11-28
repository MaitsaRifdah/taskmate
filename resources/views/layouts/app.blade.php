<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TaskMate</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">TaskMate</a>
            @auth
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="nav-link" href="{{ route('tugas.index') }}">Tugas</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="nav-link btn btn-link text-light">Keluar</button>
                </form>
            </div>
            @else
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                <a class="nav-link" href="{{ route('register') }}">Daftar</a>
            </div>
            @endauth
        </div>
    </nav>
    <main>@yield('content')</main>
</body>
</html>

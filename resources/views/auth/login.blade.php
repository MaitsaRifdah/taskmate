@extends('layouts.auth')

@section('title', 'Masuk - TaskMate')

@section('form')
    <h1 class="tm-title">Masuk ke TaskMate</h1>
    <p class="tm-sub">Lanjutkan mengatur tugas dan deadline kamu.</p>

    @if(session('status'))
        <div class="tm-ok" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="tm-field">
            <label class="tm-label" for="email">Email</label>
            <input class="tm-input" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
        </div>

        <div class="tm-field">
            <label class="tm-label" for="password">Kata sandi</label>
            <div class="tm-pass">
                <input class="tm-input" type="password" id="password" name="password" autocomplete="current-password" required>
                <button type="button" class="tm-toggle" data-target="password" aria-pressed="false">Tampilkan</button>
            </div>
        </div>

        <label class="tm-remember">
            <input type="checkbox" name="remember" id="remember">
            Ingat saya
        </label>

        @foreach($errors->all() as $error)
            <div class="tm-error" role="alert">{{ $error }}</div>
        @endforeach

        <button type="submit" class="tm-submit">Masuk</button>
    </form>

    <div class="tm-or">atau</div>

    <button type="button" id="login-google" data-url="{{ route('auth.google') }}">Lanjutkan dengan Google</button>
    <div id="google-login-error" class="tm-error" role="alert"></div>

    <div class="tm-links">
        <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
        <span>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></span>
    </div>
@endsection
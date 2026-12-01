@extends('layouts.auth')

@section('title', 'Daftar - TaskMate')

@section('form')
    <h1 class="tm-title">Buat akun TaskMate</h1>
    <p class="tm-sub">Daftar untuk mulai mencatat tugas dan deadline kuliahmu.</p>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="tm-field">
            <label class="tm-label" for="name">Nama</label>
            <input class="tm-input" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>
        </div>

        <div class="tm-field">
            <label class="tm-label" for="email">Email</label>
            <input class="tm-input" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
        </div>

        <div class="tm-field">
            <label class="tm-label" for="password">Kata sandi</label>
            <div class="tm-pass">
                <input class="tm-input" type="password" id="password" name="password" minlength="8" autocomplete="new-password" required>
                <button type="button" class="tm-toggle" data-target="password" aria-pressed="false">Tampilkan</button>
            </div>
            <p class="tm-hint">Minimal 8 karakter.</p>
        </div>

        <div class="tm-field">
            <label class="tm-label" for="password_confirmation">Konfirmasi kata sandi</label>
            <div class="tm-pass">
                <input class="tm-input" type="password" id="password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password" required>
                <button type="button" class="tm-toggle" data-target="password_confirmation" aria-pressed="false">Tampilkan</button>
            </div>
        </div>

        @foreach($errors->all() as $error)
            <div class="tm-error" role="alert">{{ $error }}</div>
        @endforeach

        <button type="submit" class="tm-submit">Daftar</button>
    </form>

    <div class="tm-links">
        <span>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></span>
    </div>
@endsection
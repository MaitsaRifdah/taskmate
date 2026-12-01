@extends('layouts.auth')

@section('title', 'Lupa kata sandi - TaskMate')

@section('form')
    <h1 class="tm-title">Lupa kata sandi?</h1>
    <p class="tm-sub">Masukkan email akunmu. Sistem akan mengirim tautan untuk mengatur ulang kata sandi.</p>

    @if(session('status'))
        <div class="tm-ok" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="tm-field">
            <label class="tm-label" for="email">Email</label>
            <input class="tm-input" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
        </div>

        @foreach($errors->all() as $error)
            <div class="tm-error" role="alert">{{ $error }}</div>
        @endforeach

        <button type="submit" class="tm-submit">Kirim tautan reset</button>
    </form>

    <div class="tm-links">
        <a href="{{ route('login') }}">Kembali ke halaman masuk</a>
    </div>
@endsection
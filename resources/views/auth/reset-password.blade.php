@extends('layouts.auth')

@section('title', 'Reset kata sandi - TaskMate')

@section('form')
    <h1 class="tm-title">Atur ulang kata sandi</h1>
    <p class="tm-sub">Buat kata sandi baru untuk akunmu.</p>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="tm-field">
            <label class="tm-label" for="email">Email</label>
            <input class="tm-input" type="email" id="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required>
        </div>

        <div class="tm-field">
            <label class="tm-label" for="password">Kata sandi baru</label>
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

        <button type="submit" class="tm-submit">Simpan kata sandi</button>
    </form>
@endsection
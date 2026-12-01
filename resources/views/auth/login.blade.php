@extends('layouts.app')
@section('content')
<div class="container py-5" style="max-width: 480px">
    <h1 class="h3 mb-4">Masuk</h1>
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    <form method="POST" action="{{ route('login.store') }}">@csrf
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Kata sandi</label><input type="password" name="password" class="form-control" required></div>
        <div class="form-check mb-3"><input type="checkbox" name="remember" id="remember" class="form-check-input"><label for="remember" class="form-check-label">Ingat saya</label></div>
        @foreach($errors->all() as $error)<div class="text-danger small mb-2">{{ $error }}</div>@endforeach
        <button class="btn btn-primary w-100">Masuk</button>
    </form>
    <div class="text-center my-3">
    <span class="text-muted">atau</span>
</div>

<button
    type="button"
    id="login-google"
    data-url="{{ route('auth.google') }}"
    class="btn btn-outline-dark w-100">

    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google Logo" class="me-2">
    Lanjutkan dengan Google
</button>

<div
    id="google-login-error"
    class="text-danger small mt-2"
    role="alert">
</div>
    <div class="d-flex justify-content-between mt-3"><a href="{{ route('password.request') }}">Lupa kata sandi?</a><a href="{{ route('register') }}">Daftar</a></div>
</div>
@endsection

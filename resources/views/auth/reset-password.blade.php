@extends('layouts.app')
@section('content')
<div class="container py-5" style="max-width: 480px">
    <h1 class="h3 mb-4">Reset kata sandi</h1>
    <form method="POST" action="{{ route('password.update') }}">@csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email', $email) }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Kata sandi baru</label><input type="password" name="password" class="form-control" minlength="8" required></div>
        <div class="mb-3"><label class="form-label">Konfirmasi kata sandi</label><input type="password" name="password_confirmation" class="form-control" minlength="8" required></div>
        @foreach($errors->all() as $error)<div class="text-danger small mb-2">{{ $error }}</div>@endforeach
        <button class="btn btn-primary w-100">Simpan kata sandi</button>
    </form>
</div>
@endsection

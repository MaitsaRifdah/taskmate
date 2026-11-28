@extends('layouts.app')
@section('content')
<div class="container py-5" style="max-width: 480px">
    <h1 class="h3 mb-3">Lupa kata sandi</h1>
    <p class="text-muted">Masukkan email. Sistem akan mengirim tautan reset kata sandi.</p>
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    <form method="POST" action="{{ route('password.email') }}">@csrf
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
        @foreach($errors->all() as $error)<div class="text-danger small mb-2">{{ $error }}</div>@endforeach
        <button class="btn btn-primary w-100">Kirim tautan reset</button>
    </form>
</div>
@endsection

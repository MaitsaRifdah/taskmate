@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 720px;">
    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    @if (session('galat_pesan'))
        <div class="alert alert-danger">{{ session('galat_pesan') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Detail tugas</h1>
        <a href="{{ route('tugas.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    <div class="card {{ $tugas->apakahTerlambat() ? 'border-danger' : '' }}">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h2 class="h4 mb-0">{{ $tugas->judul }}</h2>
                @if ($tugas->apakahTerlambat())
                    <span class="badge bg-danger">Terlambat</span>
                @endif
            </div>

            <dl class="row mb-3">
                <dt class="col-sm-4">Mata kuliah</dt>
                <dd class="col-sm-8">{{ $tugas->mataKuliah->nama }}</dd>

                <dt class="col-sm-4">Tenggat</dt>
                <dd class="col-sm-8">{{ $tugas->tenggat->translatedFormat('d M Y, H:i') }}</dd>

                <dt class="col-sm-4">Prioritas</dt>
                <dd class="col-sm-8 text-capitalize">{{ $tugas->prioritas }}</dd>

                <dt class="col-sm-4">Status</dt>
                <dd class="col-sm-8">{!! $tugas->badgeStatusHtml() !!}</dd>

                <dt class="col-sm-4">Deskripsi</dt>
                <dd class="col-sm-8">{{ $tugas->deskripsi ?: '-' }}</dd>
            </dl>

            <hr>

            {{-- Form Ubah Status Tugas (FR-16) --}}
            <form action="{{ route('tugas.ubah-status', $tugas) }}" method="POST" class="row g-2 align-items-center">
                @csrf
                @method('PATCH')
                <div class="col-auto">
                    <label for="status" class="col-form-label fw-semibold">Ubah status:</label>
                </div>
                <div class="col-auto">
                    <select name="status" id="status" class="form-select form-select-sm">
                        @if ($tugas->status !== 'selesai')
                            <option value="belum_dikerjakan" @selected($tugas->status === 'belum_dikerjakan')>Belum dikerjakan</option>
                        @endif
                        <option value="sedang_dikerjakan" @selected($tugas->status === 'sedang_dikerjakan')>Sedang dikerjakan</option>
                        <option value="selesai" @selected($tugas->status === 'selesai')>Selesai</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Perbarui status</button>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex gap-2 mt-3">
        <a href="{{ route('tugas.edit', $tugas) }}" class="btn btn-primary">Ubah</a>
        <form action="{{ route('tugas.destroy', $tugas) }}" method="POST" onsubmit="return confirm('Hapus tugas ini secara permanen?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger">Hapus</button>
        </form>
    </div>
</div>
@endsection
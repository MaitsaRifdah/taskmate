@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Daftar tugas</h1>
        <a href="{{ route('tugas.create') }}" class="btn btn-primary">+ Tambah tugas</a>
    </div>

    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    @if (session('galat_pesan'))
        <div class="alert alert-danger">{{ session('galat_pesan') }}</div>
    @endif

    {{-- FR-17, FR-21, dan fitur tambahan: cari, filter status, prioritas, mata kuliah, dan urutan --}}
    <form method="GET" action="{{ route('tugas.index') }}" class="row g-2 mb-4">
        <div class="col-md-3">
            <label for="cari" class="form-label">Cari judul</label>
            <input type="search" id="cari" name="cari" class="form-control"
                placeholder="Cari judul tugas" value="{{ $cari }}">
        </div>

        <div class="col-sm-6 col-md-2">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua</option>
                @foreach(['belum_dikerjakan' => 'Belum dikerjakan', 'sedang_dikerjakan' => 'Sedang dikerjakan', 'selesai' => 'Selesai'] as $nilai => $label)
                    <option value="{{ $nilai }}" @selected(($status ?? '') === $nilai)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-sm-6 col-md-2">
            <label for="prioritas" class="form-label">Prioritas</label>
            <select id="prioritas" name="prioritas" class="form-select">
                <option value="">Semua</option>
                @foreach(['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi'] as $nilai => $label)
                    <option value="{{ $nilai }}" @selected($prioritas === $nilai)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-sm-6 col-md-3">
            <label for="mata_kuliah_id" class="form-label">Mata kuliah</label>
            <select id="mata_kuliah_id" name="mata_kuliah_id" class="form-select">
                <option value="">Semua</option>
                @foreach($daftarMataKuliah as $mataKuliah)
                    <option value="{{ $mataKuliah->id }}" @selected((int) $mataKuliahId === $mataKuliah->id)>
                        {{ $mataKuliah->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-sm-6 col-md-2">
            <label for="urut" class="form-label">Urutkan</label>
            <select id="urut" name="urut" class="form-select">
                <option value="tenggat_terdekat" @selected($urut === 'tenggat_terdekat')>Tenggat terdekat</option>
                <option value="tenggat_terjauh" @selected($urut === 'tenggat_terjauh')>Tenggat terjauh</option>
                <option value="prioritas_tinggi" @selected($urut === 'prioritas_tinggi')>Prioritas tertinggi</option>
                <option value="mata_kuliah" @selected($urut === 'mata_kuliah')>Mata kuliah</option>
                <option value="judul" @selected($urut === 'judul')>Judul</option>
            </select>
        </div>

        <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-outline-secondary">Terapkan</button>

            @if ($cari !== '' || ($status ?? '') !== '' || $prioritas !== '' || $mataKuliahId > 0 || $urut !== 'tenggat_terdekat')
                <a href="{{ route('tugas.index') }}" class="btn btn-link">Reset filter</a>
            @endif
        </div>
    </form>

    {{-- Daftar Kartu Tugas (FR-12, FR-13, FR-14, FR-15, FR-18) --}}
    @forelse ($daftarTugas as $tugas)
        <div class="card mb-3 {{ $tugas->apakahTerlambat() ? 'border-danger' : '' }}">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <h2 class="h5 mb-0">{{ $tugas->judul }}</h2>

                        {{-- Badge Status Polimorfik --}}
                        {!! $tugas->badgeStatusHtml() !!}

                        {{-- Badge Prioritas --}}
                        @if ($tugas->prioritas === 'tinggi')
                            <span class="badge bg-danger">Tinggi</span>
                        @elseif ($tugas->prioritas === 'sedang')
                            <span class="badge bg-warning text-dark">Sedang</span>
                        @else
                            <span class="badge bg-light text-dark border">Rendah</span>
                        @endif

                        {{-- Penanda Terlambat (FR-18) --}}
                        @if ($tugas->apakahTerlambat())
                            <span class="badge bg-danger">Terlambat</span>
                        @endif
                    </div>

                    <p class="text-muted small mb-0">
                        <strong>Mata kuliah:</strong> {{ $tugas->mataKuliah->nama ?? '-' }} &middot;
                        <strong>Tenggat:</strong> {{ $tugas->tenggat->translatedFormat('d M Y, H:i') }}
                    </p>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('tugas.show', $tugas) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                    <a href="{{ route('tugas.edit', $tugas) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                    <form action="{{ route('tugas.destroy', $tugas) }}" method="POST"
                        onsubmit="return confirm('Hapus tugas ini secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-light border text-center py-4">
            Belum ada tugas yang ditampilkan.
        </div>
    @endforelse
</div>
@endsection
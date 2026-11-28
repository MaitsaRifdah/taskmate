@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 720px;">
    <h1 class="h3 mb-4">Ubah tugas</h1>
    <form method="POST" action="{{ route('tugas.update', $tugas) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label" for="judul">Judul *</label>
            <input id="judul" name="judul" class="form-control" maxlength="200" value="{{ old('judul', $tugas->judul) }}" required>
            @error('judul') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="mata_kuliah">Mata kuliah *</label>
            <input id="mata_kuliah" name="mata_kuliah" list="mata-kuliah" class="form-control" maxlength="150" value="{{ old('mata_kuliah', $tugas->mataKuliah->nama) }}" required>
            <datalist id="mata-kuliah">@foreach($namaMataKuliah as $nama)<option value="{{ $nama }}">@endforeach</datalist>
        </div>
        <div class="mb-3">
            <label class="form-label" for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4" maxlength="5000">{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label" for="tenggat">Tenggat *</label>
                <input id="tenggat" name="tenggat" type="datetime-local" class="form-control" value="{{ old('tenggat', $tugas->tenggat->format('Y-m-d\TH:i')) }}" required>
            </div>
            <div class="col-md-3"><label class="form-label" for="prioritas">Prioritas *</label>
                <select id="prioritas" name="prioritas" class="form-select">
                    @foreach(['rendah'=>'Rendah','sedang'=>'Sedang','tinggi'=>'Tinggi'] as $value=>$label)
                        <option value="{{ $value }}" @selected(old('prioritas',$tugas->prioritas)===$value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3"><label class="form-label" for="status">Status *</label>
                <select id="status" name="status" class="form-select">
                    @foreach(['belum_dikerjakan'=>'Belum dikerjakan','sedang_dikerjakan'=>'Sedang dikerjakan','selesai'=>'Selesai'] as $value=>$label)
                        <option value="{{ $value }}" @selected(old('status',$tugas->status)===$value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button class="btn btn-primary">Simpan perubahan</button>
        <a href="{{ route('tugas.show', $tugas) }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection

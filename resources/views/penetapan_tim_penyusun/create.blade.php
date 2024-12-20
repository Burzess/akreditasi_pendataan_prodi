@extends('layouts.app')

@section('title', 'Tambah Tim Penyusun')
@vite(['resources/css/create-penetapan-tim-penyusun.css', 'resources/js/app.js'])

@section('content')

    @include('components.nav_pelaksanaan_penyusunan')

    <h1>Tambah Tim Penyusun</h1>

    <form action="{{ route('penetapan_tim_penyusun.store') }}" method="POST" enctype="multipart/form-data" class="form-tambah-tim">
        @csrf
        <div class="mb-3">
            <label for="nama_PIC" class="form-label">Nama PIC</label>
            <input type="text" class="form-control @error('nama_PIC') is-invalid @enderror" id="nama_PIC" name="nama_PIC" value="{{ old('nama_PIC') }}" required>
            @error('nama_PIC')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="kriteria" class="form-label">Kriteria</label>
            <input type="text" class="form-control @error('kriteria') is-invalid @enderror" id="kriteria" name="kriteria" value="{{ old('kriteria') }}" required>
            @error('kriteria')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="surat_tugas" class="form-label">Surat Tugas</label>
            <input type="file" class="form-control @error('surat_tugas') is-invalid @enderror" id="surat_tugas" name="surat_tugas" accept=".pdf,.doc,.docx,.xlsx,.csv" required>
            @error('surat_tugas')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('penetapan_tim_penyusun.index') }}" class="btn btn-secondary">Kembali</a>
    </form>

@endsection


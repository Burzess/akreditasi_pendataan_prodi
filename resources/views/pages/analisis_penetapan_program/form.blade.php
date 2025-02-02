@extends('layouts.app')

@section('title', 'kriteria')

@section('content')
    <h1 class="mb-3 mt-2">ANALISIS DAN PENETAPAN PROGRAM PUPPS</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="{{ route('laporan_evaluasi_diri') }}">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item"><a href="{{ route('analisis_penetapan_program.index') }}">ANALISIS DAN PENETAPAN
                    PROGRAM PUPPS</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ isset($analisisPenetapanProgram) ? 'Update' : 'Create' }}</li>
        </ol>
    </nav>
    <hr>
    <div class="container mt-4">
        {{-- Tampilkan pesan error jika ada --}}
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- upload dok --}}
        <div class="container mt-4">
            <div class="card">
                <!-- Card Header -->
                <div class="card-header" style="background-color: #1795a5; color: white;">
                    <h2>Upload Dokumen</h2>
                </div>
                <div class="card-body">
                    <form
                        action="{{ isset($analisisPenetapanProgram) ? route('analisis_penetapan_program.update', ['id' => $analisisPenetapanProgram->id]) : route('analisis_penetapan_program.store') }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        @if (isset($analisisPenetapanProgram))
                            @method('PUT')
                        @endif
                        <div class="mb-3">
                            <label for="dokumen_SWOT" class="form-label fw-bold">Dokumen SWOT</label>
                            <input type="file" class="form-control @error('dokumen_SWOT') is-invalid @enderror"
                                id="dokumen_SWOT" name="dokumen_SWOT" required>
                            <small class="form-text text-danger">.pdf, .doc, .docx</small>
                            @if (isset($analisisPenetapanProgram))
                                <p class="mt-2">Dokumen Saat Ini:
                                    <a href="{{ asset('storage/' . $analisisPenetapanProgram->dokumen_SWOT) }}"
                                        target="_blank">Lihat Dokumen</a>
                                </p>
                            @endif
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            @if(isset($analisisPenetapanProgram))
                                <a href="{{ route('analisis_penetapan_program.index') }}" class="btn btn-secondary">Batal</a>
                            @endif
                            <button type="submit"
                                class="btn btn-primary">{{ isset($analisisPenetapanProgram) ? 'Perbarui' : 'Kirim' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

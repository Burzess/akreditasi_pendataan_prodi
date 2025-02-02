@extends('layouts.app')

@section('title', 'kriteria')

@section('content')
    <h1 class="mb-3 mt-2">SUPLEMEN PROGRAM STUDI</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="{{ route('laporan_evaluasi_diri')}}">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item"><a href="{{ route('suplemen_program_studi.index')}}">Sumplemen Program Studi</a></li>
            <li class="breadcrumb-item active" aria-current="page">update</li>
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
        <div class="cocol-md-12 mb-4">
            <div class="card">
                <!-- Card Header -->
                <div class="card-header" style="background-color: #1795a5; color: white;">
                    <h2>Update Dokumen</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('suplemen_program_studi.update', ['id' => $suplemenProgramStudi->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Upload Dokumen MBKM -->
                        <div class="mb-3">
                            <label for="dokumen_MBKM" class="form-label fw-bold">Dokumen MBKM</label>
                            <input type="file" class="form-control @error('dokumen_MBKM') is-invalid @enderror"
                                id="dokumen_MBKM" name="dokumen_MBKM" accept=".pdf,.doc,.docx" placeholder="Kosongkan jika tidak ad update">
                            <small class="form-text text-danger">.pdf, .doc, .docx</small>
                            @error('dokumen_MBKM')
                                <div class="alert alert-danger" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('suplemen_program_studi.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

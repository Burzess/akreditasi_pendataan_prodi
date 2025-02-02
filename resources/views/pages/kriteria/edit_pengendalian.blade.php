@extends('layouts.app')

@section('title', 'Kriteria')

@section('content')
    @include('components.nav_kriteria')

    <h1 class="mb-3 mt-2">PENGENDALIAN</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="{{ route('laporan_evaluasi_diri') }}">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item"><a href="{{ route('kriteria.show', $kriteria_id) }}">
                Kriteria C.{{ $kriteria_id }}</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Pengendalian</li>
        </ol>
    </nav>
    <hr>

    {{-- Alert Success --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Alert Error --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @php
        $section = request('section') ?? 'iku'; 
    @endphp
    <div class="container mt-4">
        <form action="{{ route('pengendalian.update', [$kriteria_id, $pengendalian]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="hidden" name="section" value="{{ $section }}">

            @if ($section == 'laporan rapat tinjau manajemen')
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h2>Upload Dokumen Laporan Rapat Tinjauan Manajemen</h2>
                    </div>
                    <div class="card-body">
                        <label class="form-label fw-bold mt-2">Dokumen Laporan Rapat Tinjauan Manajemen</label>
                        <input type="file" class="form-control" name="rapat_tinjauan">
                        @if ($pengendalian->laporan_rapat_tinjau_manajemen)
                            <p class="mt-2">Dokumen Saat Ini: 
                                <a href="{{ asset('storage/' . $pengendalian->laporan_rapat_tinjau_manajemen) }}" target="_blank">Lihat Dokumen</a>
                            </p>
                        @endif
                    </div>
                </div>
            @endif

            <div class="d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-success mt-3">Update</button>
                <a href="{{ route('pengendalian.index', $kriteria_id) }}" class="btn btn-secondary mt-3">Batal</a>
            </div>
        </form>
    </div>
@endsection

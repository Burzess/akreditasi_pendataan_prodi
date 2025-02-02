@extends('layouts.app')

@section('title', 'Kriteria')

@section('content')
    @include('components.nav_kriteria')

    <h1 class="mb-3 mt-2">PENINGKATAN</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="{{ route('laporan_evaluasi_diri') }}">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item"><a href="{{ route('kriteria.show', $kriteria_id) }}">Kriteria
                    C.{{ $kriteria_id }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Peningkatan</li>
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
        <form action="{{ route('peningkatan.update', [$kriteria_id, $peningkatan->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="hidden" name="section" value="{{ $section }}">

            @if ($section == 'laporan rapat tindak lanjut')
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h2>Upload Dokumen Laporan Rapat Tindak Lanjut</h2>
                    </div>
                    <div class="card-body">
                        <label class="form-label fw-bold mt-2">Dokumen Laporan Rapat Tindak Lanjut</label>
                        <input type="file" class="form-control" name="laporan_rapat_tindak_lanjut">
                        @if ($peningkatan->laporan_rapat_tindak_lanjut)
                            <p class="mt-2">Dokumen Saat Ini: 
                                <a href="{{ asset('storage/' . $peningkatan->laporan_rapat_tindak_lanjut) }}" target="_blank">Lihat Dokumen</a>
                            </p>
                        @endif
                    </div>
                </div>
            @endif

            @if ($section == 'dokumen_survey')
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h2>Upload Laporan Survei</h2>
                    </div>
                    <div class="card-body">
                        <label class="form-label fw-bold mt-2">Laporan Survei</label>
                        <input type="file" class="form-control" name="dokumen_survey">
                        @if ($peningkatan->dokumen_survey)
                            <p class="mt-2">Laporan Saat Ini: 
                                <a href="{{ asset('storage/' . $peningkatan->dokumen_survey) }}" target="_blank">Lihat Laporan</a>
                            </p>
                        @endif
                    </div>
                </div>
            @endif

            <div class="d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-success mt-3">Update</button>
                <a href="{{ route('peningkatan.index', $kriteria_id) }}" class="btn btn-secondary mt-3">Batal</a>
            </div>
        </form>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'kriteria')

@section('content')
    @include('components.nav_kriteria')

    <h1 class="mb-3 mt-2">PELAKSANAAN</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="#">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item"><a href="{{ route('kriteria.show', $kriteria_id) }}">Kriteria
                    C.{{ $kriteria_id }}</a></li>
            <li class="breadcrumb-item">Pelaksanaan</li>
            <li class="breadcrumb-item active" aria-current="page">create</li>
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
        {{-- IKU --}}
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h2>Data IKU</h2>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th>Keterangan</th>
                                <th>Target</th>
                                <th>Capaian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($penetapan)
                                <tr>
                                    <td>{{ $penetapan->iku->keterangan }}</td>
                                    <td>{{ $penetapan->iku->target }}</td>
                                    <td>{{ $penetapan->iku->capaian }}%</td>
                                </tr>
                            @else
                                <tr>
                                    <td colspan="3" class="text-center">Data IKU belum tersedia</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tabel IKT -->
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h2>Data IKT</h2>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th>Keterangan</th>
                                <th>Target</th>
                                <th>Capaian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($penetapan)
                                <tr>
                                    <td>{{ $penetapan->IKT->keterangan }}</td>
                                    <td>{{ $penetapan->IKT->target }}</td>
                                    <td>{{ $penetapan->IKT->capaian }}%</td>
                                </tr>
                            @else
                                <tr>
                                    <td colspan="3" class="text-center">Data IKT belum tersedia</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- upload dok --}}
        <div class="cocol-md-12 mb-4">
            <div class="card">
                <!-- Card Header -->
                <div class="card-header" style="background-color: #1795a5; color: white;">
                    <h2>Upload Dokumen</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('pelaksanaan.store', $kriteria_id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <!-- Upload SOP -->
                        <div class="mb-3">
                            <label for="dokumen_SOP" class="form-label fw-bold">SOP</label>
                            <input type="file" class="form-control @error('dokumen_SOP') is-invalid @enderror"
                                id="dokumen_SOP" name="dokumen_SOP" accept=".pdf,.doc,.docx" required>
                            <small class="form-text text-danger">.pdf, .doc, .docx</small>
                            @error('dokumen_SOP')
                                <div class="alert alert-danger" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Upload RENOP -->
                        <div class="mb-3">
                            <label for="laporan_pelaksanaan" class="form-label fw-bold">Laporan Pelaksana</label>
                            <input type="file" class="form-control @error('laporan_pelaksanaan') is-invalid @enderror"
                                id="laporan_pelaksanaan" name="laporan_pelaksanaan" accept=".pdf,.doc,.docx" required>
                            <small class="form-text text-danger">.pdf, .doc, .docx</small>
                            @error('laporan_pelaksanaan')
                                <div class="alert alert-danger" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection



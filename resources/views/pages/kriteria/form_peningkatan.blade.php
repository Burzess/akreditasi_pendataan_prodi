@extends('layouts.app')

@section('title', 'kriteria')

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
        <div class="container mt-4">
            <div class="card">
                <!-- Card Header -->
                <div class="card-header" style="background-color: #1795a5; color: white;">
                    <h2>Upload Dokumen</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('peningkatan.store', $kriteria_id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="laporan_rapat_tindak_lanjut" class="form-label fw-bold">Laporan Rapat Tinjauan Manajemen</label>
                            <input type="file" class="form-control" id="laporan_rapat_tindak_lanjut" name="laporan_rapat_tindak_lanjut" accept=".pdf,.doc,.docx" required>
                            <small class="form-text text-danger">.pdf, .doc, .docx</small>
                        </div>

                        <div class="mb-3">
                            <label for="RENOP" class="form-label fw-bold">RENOP</label>
                            <input type="file" class="form-control" id="RENOP" name="RENOP" accept=".pdf,.doc,.docx" required>
                            <small class="form-text text-danger">.pdf, .doc, .docx</small>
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

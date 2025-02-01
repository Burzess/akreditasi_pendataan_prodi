@extends('layouts.app')

@section('title', 'kriteria')

@section('content')
    @include('components.nav_kriteria')

    <h1 class="mb-3 mt-2">PELAKSANAAN</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="{{ route('laporan_evaluasi_diri') }}">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item"><a href="{{ route('kriteria.show', $kriteriaId) }}">Kriteria C.{{ $kriteriaId }}</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Pelaksana</li>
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

    @if ($pelaksanaan)
        <div class="container mt-4">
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
                                @if ($pelaksanaan)
                                    <tr>
                                        <td>{{ $pelaksanaan->iku->iku->keterangan }}</td>
                                        <td>{{ $pelaksanaan->iku->iku->target }}</td>
                                        <td>{{ $pelaksanaan->iku->iku->capaian }}%</td>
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
                                @if ($pelaksanaan)
                                    <tr>
                                        <td>{{ $pelaksanaan->ikt->ikt->keterangan }}</td>
                                        <td>{{ $pelaksanaan->ikt->ikt->target }}</td>
                                        <td>{{ $pelaksanaan->ikt->ikt->capaian }}%</td>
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
            {{-- {{$pelaksanaan->iku->iku}} --}}

            <div class="col-md-12 mb-4">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h2>Dokumen Pelaksanaan</h2>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead class="bg-dark text-white">
                                <tr>
                                    <th>Nama Dokumen</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Dokumen SOP</td>
                                    <td>
                                        <a href="{{ asset('storage/' . $pelaksanaan->dokumen_SOP) }}" target="_blank"
                                            class="btn btn-primary btn-sm">Preview</a>
                                        <a href="{{ route('pelaksanaan.edit', ['kriteria_id' => $pelaksanaan->kriteria_id, 'pelaksanaan' => $pelaksanaan->id, 'section' => 'sop']) }}" class="btn btn-warning">Edit Dokumen</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Laporan Pelaksana</td>
                                    <td>
                                        <a href="{{ asset('storage/' . $pelaksanaan->laporan_pelaksanaan) }}"
                                            target="_blank" class="btn btn-primary btn-sm">Preview</a>
                                        <a href="{{ route('pelaksanaan.edit', ['kriteria_id' => $pelaksanaan->kriteria_id, 'pelaksanaan' => $pelaksanaan->id, 'section' => 'laporan']) }}" class="btn btn-warning">Edit Dokumen</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @else
        <script>
            window.location.href = '{{ route('pelaksanaan.create', ['kriteria_id' => $kriteriaId]) }}';
        </script>
    @endif

@endsection

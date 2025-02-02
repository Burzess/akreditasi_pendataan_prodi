@extends('layouts.app')

@section('title', 'kriteria')

@section('content')
    @include('components.nav_kriteria')

    <h1 class="mb-3 mt-2">PENINGKATANA</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="{{ route('laporan_evaluasi_diri') }}">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item"><a href="{{ route('kriteria.show', $kriteriaId) }}">
                Kriteria C.{{ $kriteriaId }}</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Peningkatan</li>
        </ol>
    </nav>
    <hr>
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($peningkatan)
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
                                @if ($iku)
                                    <tr>
                                        <td>{{ $iku->iku->keterangan }}</td>
                                        <td>{{ $iku->iku->target }}</td>
                                        <td>{{ $iku->iku->capaian }}%</td>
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
                                @if ($ikt)
                                    <tr>
                                        <td>{{ $ikt->ikt->keterangan }}</td>
                                        <td>{{ $ikt->ikt->target }}</td>
                                        <td>{{ $ikt->ikt->capaian }}%</td>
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

            <div class="col-md-12 mb-4">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h2>Dokumen Peningkatan</h2>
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
                                    <td>Laporan Rapat Tindak Lanjut</td>
                                    <td>
                                        <a href="{{ asset('storage/' . $peningkatan->laporan_rapat_tindak_lanjut) }}" target="_blank"
                                            class="btn btn-primary btn-sm">Preview</a>
                                        <a href="{{ route('peningkatan.edit', ['kriteria_id' => $peningkatan->kriteria_id, 'peningkatan' => $peningkatan->id, 'section' => 'laporan rapat tindak lanjut']) }}" class="btn btn-warning">Edit Dokumen</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>RENOP</td>
                                    <td>
                                        <a href="{{ asset('storage/' . $peningkatan->RENOP) }}" target="_blank"
                                            class="btn btn-primary btn-sm">Preview</a>
                                        <a href="{{ route('peningkatan.edit', ['kriteria_id' => $peningkatan->kriteria_id, 'peningkatan' => $peningkatan->id, 'section' => 'dokumen_AMI']) }}" class="btn btn-warning">Edit Dokumen</a>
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
            window.location.href = '{{ route("peningkatan.create", ['kriteria_id' => $kriteriaId]) }}';
        </script>
    @endif
    
@endsection

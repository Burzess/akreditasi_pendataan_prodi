@extends('layouts.app')

@section('title', 'kriteria')

@section('content')
    <h1 class="mb-3 mt-2">SUPLEMEN PROGRAM STUDI</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="#">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item" active" aria-current="page">Sumplemen Program Studi</li>
        </ol>
    </nav>
    <hr>
    @if ($suplemenProgramStudis)
        @if (session('success'))
            <div class="alert-container">
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h2>Dokumen SUPLEMEN PROGRAM STUDI</h2>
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
                                <td>MBKM</td>
                                <td>
                                    <a href="{{ asset('storage/' . $suplemenProgramStudis->dokumen_MBKM) }}" target="_blank"
                                        class="btn btn-primary btn-sm">Preview</a>
                                    <a href="{{ route('suplemen_program_studi.edit', ['id' => $suplemenProgramStudis->id]) }}"
                                        class="btn btn-warning btn-sm">Update</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Card untuk menampilkan detail mata kuliah -->
        <div class="col-md-12 mt-4">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between">
                    <h2>Detail Mata Kuliah</h2>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead class="bg-dark text-white text-center">
                            <tr>
                                <th>Semester</th>
                                <th>Nama Mata Kuliah</th>
                                <th>Teori</th>
                                <th>Praktikum</th>
                                <th>SKS</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="detailBody">
                            @foreach ($suplemenProgramStudis->mataKuliahs as $mk)
                                <tr>
                                    <td class="text-center">{{ $mk->semester }}</td>
                                    <td>{{ $mk->nama_mata_kuliah }}</td>
                                    <td class="text-center">{{ $mk->teori }}</td>
                                    <td class="text-center">{{ $mk->praktikum }}</td>
                                    <td class="text-center">{{ $mk->sks }}</td>
                                    <td>{{ $mk->keterangan }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('matakuliah.edit', ['id' => $mk->id]) }}"
                                            class="btn btn-warning btn-sm">Update</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <script>
            window.location.href = '{{ route('suplemen_program_studi.create') }}';
        </script>
    @endif
@endsection

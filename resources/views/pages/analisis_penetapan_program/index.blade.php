@extends('layouts.app')

@section('title', 'kriteria')

@section('content')
    <h1 class="mb-3 mt-2">ANALISIS DAN PENETAPAN PROGRAM PUPPS</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="{{ route('laporan_evaluasi_diri') }}">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item active" aria-current="page">ANALISIS DAN PENETAPAN PROGRAM PUPPS</li>
        </ol>
    </nav>
    <hr>

    @if (session('success'))
        <div class="alert-container">
            <div id="success-message" class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if ($analisisPenetapanProgram)
        <div class="container mt-4">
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
                        <h2>Dokumen ANALISIS DAN PENETAPAN PROGRAM PUPPS</h2>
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
                                    <td>Dokumen SWOT</td>
                                    <td>
                                        <a href="{{ asset('storage/' . $analisisPenetapanProgram->dokumen_SWOT) }}" target="_blank"
                                            class="btn btn-primary btn-sm">Preview</a>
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
            window.location.href = '{{ route('analisis_penetapan_program.create') }}';
        </script>
    @endif
@endsection

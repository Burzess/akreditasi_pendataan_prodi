@extends('layouts.app')

@section('title', 'kriteria')

@section('content')
    @include('components.nav_kriteria')

    <h1 class="mb-3 mt-2">Kriteria - C.{{ $kriteria->id . " " . $kriteria->nama_kriteria }}</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="#">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item"><a href="#">Kriteria</a></li>
            <li class="breadcrumb-item active" aria-current="page">C.{{ $kriteria->id }}</li>
        </ol>
    </nav>
    <hr>
    <div class="container mt-4">
        <div class="row">
            <!-- Card 1 -->
            <div class="col-md-4 mb-3">
                <a href="{{route('penetapan.index', $kriteria->id)}}" class="text-decoration-none">
                    <div class="card text-center shadow-sm bg-secondary text-white d-flex flex-column" style="min-height: 150px;">
                        <div class="card-body">
                            <h5 class="card-title text-white">Penetapan</h5>
                            <p class="card-text">Deskripsi singkat Penetapan</p>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Card 2 -->
            <div class="col-md-4 mb-3">
                <a href="{{ route('pelaksanaan.index', $kriteria->id)}}" class="text-decoration-none">
                    <div class="card text-center shadow-sm bg-danger text-white d-flex flex-column" style="min-height: 150px;">
                        <div class="card-body">
                            <h5 class="card-title text-white">Pelaksanaan</h5>
                            <p class="card-text">Deskripsi singkat tentang Pelaksanaan</p>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Card 3 -->
            <div class="col-md-4 mb-3">
                <a href="{{ route('evaluasi.index', $kriteria->id)}}" class="text-decoration-none">
                    <div class="card text-center shadow-sm bg-warning text-white d-flex flex-column" style="min-height: 150px;">
                        <div class="card-body">
                            <h5 class="card-title text-white">Evaluasi</h5>
                            <p class="card-text">Deskripsi singkat tentang Evaluasi</p>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Card 4 -->
            <div class="col-md-4 mb-3">
                <a href="{{ route('pengendalian.index', $kriteria->id)}}" class="text-decoration-none">
                    <div class="card text-center shadow-sm bg-primary text-white d-flex flex-column" style="min-height: 150px;">
                        <div class="card-body">
                            <h5 class="card-title text-white">Pengendalian</h5>
                            <p class="card-text">Deskripsi singkat tentang Pengendalian</p>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Card 5 -->
            <div class="col-md-4 mb-3">
                <a href="{{ route('peningkatan.index', $kriteria->id)}}" class="text-decoration-none">
                    <div class="card text-center shadow-sm bg-success text-white d-flex flex-column" style="min-height: 150px;">
                        <div class="card-body">
                            <h5 class="card-title text-white">Peningkatan</h5>
                            <p class="card-text">Deskripsi singkat tentang Peningkatan</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>


    {{-- <div class="d-flex justify-content-between align-items-center mb-3 mt-4">
        <a href="{{ route('penetapan_tim_penyusun.create') }}" class="btn btn-success mb-3">Tambah Data</a>
        <input type="text" id="searchInput" class="form-control w-25" placeholder="Cari tim..." onkeyup="searchTasks()">
    </div> --}}

@endsection

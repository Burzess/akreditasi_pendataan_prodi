@extends('layouts.app')

@section('title', 'Jadwal Kegiatan')

@section('content')
    @include('components.nav_pelaksanaan_penyusunan')
    <!-- Breadcrumb -->

    <div class="container mt-2">
        <h1>Upload Jadwal Kegiatan</h1>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Kerangka</a></li>
                <li class="breadcrumb-item"><a href="#">Pelaksanaan Penyusunan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Jadwal Kegiatan</li>
            </ol>
        </nav>
        <hr>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('jadwal_kegiatan.upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3 mt-4">
                <label for="judul" class="form-label" style="font-weight: bold">Nama Jadwal</label>
                <input type="text" name="judul" id="judul" class="form-control"
                    placeholder="Masukkan judul jadwal kegiatan" required>
            </div>

            <div class="mb-3">
                <label for="periode" class="form-label" style="font-weight: bold">Periode/Tahun</label>
                <input type="text" name="periode" id="periode" class="form-control"
                    placeholder="Masukkan periode kegiatan" required>
            </div>

            <div class="mb-3">
                <label for="file_jadwal" class="form-label" style="font-weight: bold">Upload File Jadwal</label>
                <input type="file" name="file_jadwal" id="file_jadwal" class="form-control"
                    accept=".pdf,.doc,.docx,.xls,.xlsx" required>
                <small class="form-text text-muted" style="color: red;">Format yang diizinkan: PDF, DOC, DOCX, XLS,
                    XLSX.</small>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-success">Upload</button>
            </div>
        </form>

    </div>
@endsection

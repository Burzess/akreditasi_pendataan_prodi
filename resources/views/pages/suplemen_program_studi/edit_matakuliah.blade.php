@extends('layouts.app')

@section('title', 'kriteria')

@section('content')
    <h1 class="mb-3 mt-2">SUPLEMEN PROGRAM STUDI</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="{{ route('laporan_evaluasi_diri')}}">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item"><a href="{{ route('suplemen_program_studi.index')}}">Sumplemen Program Studi</a></li>
            <li class="breadcrumb-item active" aria-current="page">Update Matakuliah</li>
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
        {{-- upload dok --}}
        <div class="cocol-md-12 mb-4">
            <div class="card">
                <!-- Card Header -->
                <div class="card-header" style="background-color: #1795a5; color: white;">
                    <h2>Update Data</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('matakuliah.update', ['id' => $matakuliah->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="semester">Semester</label>
                            <input type="text" class="form-control" id="semester" name="semester" value="{{ $matakuliah->semester }}">
                        </div>
                        <div class="form-group">
                            <label for="nama_mata_kuliah">Nama Mata Kuliah</label>
                            <input type="text" class="form-control" id="nama_mata_kuliah" name="nama_mata_kuliah" value="{{ $matakuliah->nama_mata_kuliah }}">
                        </div>
                        <div class="form-group">
                            <label for="teori">Teori</label>
                            <input type="text" class="form-control" id="teori" name="teori" value="{{ $matakuliah->teori }}">
                        </div>
                        <div class="form-group">
                            <label for="praktikum">Praktikum</label>
                            <input type="text" class="form-control" id="praktikum" name="praktikum" value="{{ $matakuliah->praktikum }}">
                        </div>
                        <div class="form-group">
                            <label for="sks">SKS</label>
                            <input type="text" class="form-control" id="sks" name="sks" value="{{ $matakuliah->sks }}">
                        </div>
                        <div class="form-group">
                            <label for="keterangan">Keterangan</label>
                            <input type="text" class="form-control" id="keterangan" name="keterangan" value="{{ $matakuliah->keterangan }}">
                        </div>
                        <div class="d-flex justify-content-end mt-3 gap-2">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('suplemen_program_studi.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection


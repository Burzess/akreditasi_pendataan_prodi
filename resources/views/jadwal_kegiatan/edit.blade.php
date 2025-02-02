@extends('layouts.app')

@section('content')
    @include('components.nav_pelaksanaan_penyusunan')
    <!-- Breadcrumb -->

    <div class="container mt-2">
        <h1>Edit Jadwal Kegiatan</h1>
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

        <form action="{{ route('jadwal_kegiatan.update', $jadwal->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3 mt-4">
                <label for="judul" class="form-label" style="font-weight: bold">Nama Jadwal</label>
                <input type="text" name="judul" id="judul" class="form-control"
                value="{{ old('judul', $jadwal->judul) }}" placeholder="Masukkan judul jadwal kegiatan" required>
            </div>
            <div class="mb-3">
                <label for="file_jadwal" class="form-label" style="font-weight: bold">Upload File Jadwal</label>
                @if($jadwal->file_jadwal)
                    <p>File saat ini: 
                        <a href="{{ asset('storage/' . $jadwal->file_jadwal) }}" target="_blank">Lihat File</a>
                    </p>
                @endif
                <input type="file" name="file_jadwal" id="file_jadwal" class="form-control"
                    accept=".pdf,.doc,.docx,.xls,.xlsx">
                <small class="form-text text-muted" style="color: red;">Format yang diizinkan: PDF, DOC, DOCX, XLS, XLSX.</small>
            </div>            

            <div class="d-flex justify-content-end gap-2 text-end">
                <button type="submit" class="btn btn-success">Edit</button>
                <a href="{{ route('jadwal_kegiatan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>

    </div>
@endsection
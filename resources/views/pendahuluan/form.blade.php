@extends('dashboard')

@section('title', 'Pendahuluan')

@section('content')
    <div class="container mt-3">
        <h1 class="mb-3" style="color:goldenrod">{{ isset($pendahuluan) ? 'Edit Pendahuluan' : 'Tambah Pendahuluan' }}</h1>
        
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Struktur Laporan</a></li>
                <li class="breadcrumb-item"><a href="{{ route('pendahuluan.index') }}">Pendahuluan</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ isset($pendahuluan) ? 'Edit' : 'Create' }}</li>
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

        <div class="card shadow-lg">
            <div class="card-body">
                <!-- Form Dasar Penyusunan -->
                <form action="{{ isset($pendahuluan) ? route('pendahuluan.update', $pendahuluan->id) : route('pendahuluan.store') }}" method="POST">
                    @csrf
                    @if (isset($pendahuluan))
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="dasar_penyusunan" class="form-label fw-bold">Dasar Penyusunan</label>
                        <textarea name="dasar_penyusunan" id="dasar_penyusunan" class="form-control" placeholder="Masukkan dasar penyusunan..." rows="10" required>{{ old('dasar_penyusunan', $pendahuluan->dasar_penyusunan ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="tim_penyusun" class="form-label fw-bold">Tim Penyusun & Tanggung Jawabnya</label>
                        <textarea name="tim_penyusun_dan_tanggung_jawabnya" id="tim_penyusun" class="form-control" placeholder="Masukkan tim penyusun dan tanggung jawabnya..." rows="10" required>{{ old('tim_penyusun_dan_tanggung_jawabnya', $pendahuluan->tim_penyusun_dan_tanggung_jawabnya ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="mekanisme_kerja" class="form-label fw-bold">Mekanisme Kerja Penyusunan LED</label>
                        <textarea name="mekanisme_kerja" id="mekanisme_kerja" class="form-control" placeholder="Masukkan mekanisme kerja penyusunan LED..." rows="10" required>{{ old('mekanisme_kerja', $pendahuluan->mekanisme_kerja ?? '') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary">{{ isset($pendahuluan) ? 'Update' : 'Simpan' }}</button>
                        <button type="reset" class="btn btn-warning">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

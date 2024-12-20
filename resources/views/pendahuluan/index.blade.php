@extends('dashboard')

@section('title', 'Pendahuluan')

@section('content')
    <div class="container mt-3">
        <h1 class="mb-3" style="color:goldenrod">Pendahuluan</h1>
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Struktur Laporan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pendahuluan</li>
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

        <!-- Form Dasar Penyusunan -->
        <form action="{{ route('jadwal_kegiatan.uploadDasarPenyusunan') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="dasar_penyusunan" class="form-label" style="font-weight: bold; font-size:18pt;">Dasar
                    Penyusunan</label>
                <textarea name="dasar_penyusunan" id="dasar_penyusunan" class="form-control" placeholder="Masukkan dasar penyusunan..."
                    rows="5" required></textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-success">Submit</button>
            </div>
        </form>

        <!-- Form Tim Penyusun & Tanggung Jawabnya -->
        <form action="{{ route('jadwal_kegiatan.uploadTimPenyusun') }}" method="POST">
            @csrf
            <div class="mb-3 mt-4">
                <label for="tim_penyusun" class="form-label" style="font-weight: bold; font-size:18pt;">Tim Penyusun &
                    Tanggung
                    Jawabnya</label>
                <textarea name="tim_penyusun" id="tim_penyusun" class="form-control"
                    placeholder="Masukkan tim penyusun dan tanggung jawabnya..." rows="5" required></textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-success">Submit</button>
            </div>
        </form>

        <!-- Form Mekanisme Kerja Penyusunan LED -->
        <form class="mb-4" action="{{ route('jadwal_kegiatan.uploadMekanismeKerja') }}" method="POST">
            @csrf
            <div class="mb-3 mt-4">
                <label for="mekanisme_kerja" class="form-label" style="font-weight: bold; font-size:18pt;">Mekanisme Kerja
                    Penyusunan LED</label>
                <textarea name="mekanisme_kerja" id="mekanisme_kerja" class="form-control"
                    placeholder="Masukkan mekanisme kerja penyusunan LED..." rows="5" required></textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-success">Submit</button>
            </div>
        </form>
    </div>
@endsection

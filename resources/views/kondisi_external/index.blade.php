@extends('dashboard')

@section('title', 'Kondisi External')

@section('content')
    <div class="container mt-3">
        <h1 class="mb-3" style="color:goldenrod">Kondisi External</h1>
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Struktur Laporan</a></li>
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Laporan Evaluasi Diri</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kondisi External</li>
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
        <form action="#" method="POST">
            @csrf
            <div class="mb-3">
                <label for="kondisi_external" class="form-label" style="font-weight: bold; font-size:18pt;">Kondisi External</label>
                <textarea name="kondisi_external" id="kondisi_external" class="form-control" placeholder="Masukkan kondisi external..."
                    rows="5" required></textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-success">Submit</button>
            </div>
        </form>
    </div>
@endsection

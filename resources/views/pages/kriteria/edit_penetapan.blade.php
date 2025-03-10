@extends('layouts.app')

@section('title', 'Edit Penetapan')

@section('content')
    @include('components.nav_kriteria')

    <h1 class="mb-3 mt-2">EDIT PENETAPAN</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="{{ route('laporan_evaluasi_diri') }}">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item"><a href="{{ route('kriteria.show', $kriteria_id) }}">Kriteria
                    C.{{ $kriteria_id }}</a></li>
            <li class="breadcrumb-item">Penetapan</li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>
    <hr>

    <div class="container mt-4">
        @if (session()->has('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @php
            $section = request('section') ?? 'iku';
        @endphp

        <form action="{{ route('penetapan.update', [$kriteria_id, $penetapan->id]) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="hidden" name="section" value="{{ $section }}">
            @if ($section == 'iku')
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h2>IKU</h2>
                    </div>
                    <div class="card-body">
                        <label class="form-label fw-bold">Keterangan</label>
                        <textarea name="keterangan_iku" class="form-control">{{ $penetapan->iku->keterangan ?? '' }}</textarea>

                        <label class="form-label fw-bold mt-2">Target</label>
                        <input type="text" class="form-control" name="target_iku"
                            value="{{ $penetapan->iku->target ?? '' }}">

                        <label class="form-label fw-bold mt-2">Capaian (%)</label>
                        <input type="number" class="form-control" name="capaian_iku"
                            value="{{ $penetapan->iku->capaian ?? '' }}" min="0" max="100">
                    </div>
                </div>
            @endif

            @if ($section == 'ikt')
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h2>IKT</h2>
                    </div>
                    <div class="card-body">
                        <label class="form-label fw-bold">Keterangan</label>
                        <textarea name="keterangan_ikt" class="form-control">{{ $penetapan->ikt->keterangan ?? '' }}</textarea>

                        <label class="form-label fw-bold mt-2">Target</label>
                        <input type="text" class="form-control" name="target_ikt"
                            value="{{ $penetapan->ikt->target ?? '' }}">

                        <label class="form-label fw-bold mt-2">Capaian (%)</label>
                        <input type="number" class="form-control" name="capaian_ikt"
                            value="{{ $penetapan->ikt->capaian ?? '' }}" min="0" max="100">
                    </div>
                </div>
            @endif

            @if ($section == 'RENTRA')
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h2>Upload Dokumen</h2>
                    </div>
                    <div class="card-body">
                        <label class="form-label fw-bold">RENTRA</label>
                        <input type="file" class="form-control" name="RENTRA">
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-success mt-3">Update</button>
                    <a href="{{ route('penetapan.index', $kriteria_id) }}" class="btn btn-secondary mt-3">Batal</a>
                </div>
            @endif

            @if ($section == 'RENOP')
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h2>Upload Dokumen</h2>
                    </div>
                    <div class="card-body">
                        <label class="form-label fw-bold mt-2">RENOP</label>
                        <input type="file" class="form-control" name="RENOP">
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-success mt-3">Update</button>
                    <a href="{{ route('penetapan.index', $kriteria_id) }}" class="btn btn-secondary mt-3">Batal</a>
                </div>
            @endif

            @if ($section == 'SK')
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h2>Upload Dokumen</h2>
                    </div>
                    <div class="card-body">
                        <label class="form-label fw-bold mt-2">SK</label>
                        <input type="file" class="form-control" name="SK">
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-success mt-3">Update</button>
                    <a href="{{ route('penetapan.index', $kriteria_id) }}" class="btn btn-secondary mt-3">Batal</a>
                </div>
            @endif

            @if ($section == 'standar_mutu')
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h2>Upload Dokumen</h2>
                    </div>
                    <div class="card-body">
                        <label class="form-label fw-bold mt-2">Standar Mutu</label>
                        <input type="file" class="form-control" name="standar_mutu">
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-success mt-3">Update</button>
                    <a href="{{ route('penetapan.index', $kriteria_id) }}" class="btn btn-secondary mt-3">Batal</a>
                </div>
            @endif
        </form>
    </div>
@endsection

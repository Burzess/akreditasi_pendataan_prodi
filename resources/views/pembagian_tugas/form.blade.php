@extends('layouts.app')

@section('content')
    <div class="container">
        @include('components.nav_pelaksanaan_penyusunan')

        <div class="container mt-2">
            <h1 class="h1">{{ isset($tugas) ? 'Edit Tugas' : 'Tambah Tugas' }}</h1>

            <div class="d-flex justify-content-between align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Kerangka</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pembagian Tugas</li>
                    </ol>
                </nav>
                <a href="{{ route('pembagian_tugas.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
            <hr>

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
                    <form
                        action="{{ isset($tugas) ? route('pembagian_tugas.update', $tugas->id) : route('pembagian_tugas.store') }}"
                        method="POST">
                        @csrf
                        @if (isset($tugas))
                            @method('PUT')
                        @endif
                        <div class="mb-3">
                            <label for="nama_PIC" class="form-label fw-bold">Nama PIC</label>
                            <input type="text" name="nama_PIC" id="nama_PIC" class="form-control"
                                value="{{ old('nama_PIC', $tugas->nama_PIC ?? '') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama_anggota" class="form-label fw-bold">Nama Anggota</label>
                            <input type="text" name="nama_anggota" id="nama_anggota" class="form-control"
                                value="{{ old('nama_anggota', $tugas->nama_anggota ?? '') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="kriteria_id" class="form-label fw-bold">Kriteria Tugas</label>
                            <select name="kriteria_id" id="kriteria_id" class="form-select"
                                onchange="toggleCustomKriteria()">
                                <option value="" disabled selected>Pilih Kriteria</option>
                                @foreach ($allKriterias as $kriteria)
                                    <option value="{{ $kriteria->id }}"
                                        {{ old('kriteria_id', $tugas->kriteria_id ?? '') == $kriteria->id ? 'selected' : '' }}>
                                        C.{{ $kriteria->id . ' ' . $kriteria->nama_kriteria }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="custom_kriteria" id="custom_kriteria"
                                class="form-control mt-2 d-none" placeholder="Masukkan kriteria lainnya">
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit"
                                class="btn btn-primary">{{ isset($tugas) ? 'Update' : 'Simpan' }}</button>
                            <button type="reset" class="btn btn-warning">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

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

            <div class="card shadow-lg">
                <div class="card-body">
                    <form action="{{ isset($tugas) ? route('pembagian_tugas.update', $tugas->id) : route('pembagian_tugas.store') }}"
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
                            <label for="kriteria_tugas" class="form-label fw-bold">Kriteria Tugas</label>
                            <select name="kriteria_tugas" id="kriteria_tugas" class="form-select" onchange="toggleCustomKriteria()">
                                <option value="" disabled selected>Pilih Kriteria</option>
                                <option value="C.1" {{ old('kriteria_tugas', $tugas->kriteria_tugas ?? '') == 'C.1' ? 'selected' : '' }}>Kriteria 1</option>
                                <option value="C.2" {{ old('kriteria_tugas', $tugas->kriteria_tugas ?? '') == 'C.2' ? 'selected' : '' }}>Kriteria 2</option>
                                <option value="C.3" {{ old('kriteria_tugas', $tugas->kriteria_tugas ?? '') == 'C.3' ? 'selected' : '' }}>Kriteria 3</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                            <input type="text" name="custom_kriteria" id="custom_kriteria" class="form-control mt-2 d-none"
                                placeholder="Masukkan kriteria lainnya">
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary">{{ isset($tugas) ? 'Update' : 'Simpan' }}</button>
                            <button type="reset" class="btn btn-warning">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleCustomKriteria() {
            const selectElement = document.getElementById('kriteria_tugas');
            const customInput = document.getElementById('custom_kriteria');
            if (selectElement.value === 'lainnya') {
                customInput.classList.remove('d-none');
                customInput.setAttribute('required', 'required');
            } else {
                customInput.classList.add('d-none');
                customInput.removeAttribute('required');
                customInput.value = '';
            }
        }
    </script>
@endsection

@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="container mt-2">
            <h1 class="h1">{{ isset($tim) ? 'Edit Tim Identitas Tim Penyusun' : 'Tambah Identitas Tim Penyusun' }}</h1>

            <div class="d-flex justify-content-between align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Penetapan Tim Penyusun</li>
                    </ol>
                </nav>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
            </div>
            <hr>

            <div class="card shadow-lg">
                <div class="card-body">
                    <form
                        action="{{ isset($tim) ? route('penetapan_tim_penyusun.update', $tim->id) : route('penetapan_tim_penyusun.store') }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        @if (isset($tim))
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="nama_PIC" class="form-label fw-bold">Nama</label>
                            <input type="text" name="nama_PIC" id="nama_PIC" class="form-control"
                                value="{{ old('nama_PIC', $tim->nama_PIC ?? '') }}" required>
                            @error('nama_PIC')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nama_PIC" class="form-label fw-bold">NIP</label>
                            <input type="text" name="nama_PIC" id="nama_PIC" class="form-control"
                                value="{{ old('nama_PIC', $tim->nama_PIC ?? '') }}" required>
                            @error('nama_PIC')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nama_PIC" class="form-label fw-bold">Jabatan</label>
                            <input type="text" name="nama_PIC" id="nama_PIC" class="form-control"
                                value="{{ old('nama_PIC', $tim->nama_PIC ?? '') }}" required>
                            @error('nama_PIC')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary">{{ isset($tim) ? 'Update' : 'Simpan' }}</button>
                            <button type="reset" class="btn btn-warning">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function toggleCustomKriteria() {
            const selectElement = document.getElementById('kriteria');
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

@extends('layouts.app')

@section('content')
    <div class="container">
        @include('components.nav_pelaksanaan_penyusunan')

        <div class="container mt-2">
            <h1 class="h1">{{ isset($tim) ? 'Edit Tim' : 'Tambah Tim' }}</h1>

            <div class="d-flex justify-content-between align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Kerangka</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Penetapan Tim Penyusun</li>
                    </ol>
                </nav>
                <a href="{{ route('penetapan_tim_penyusun.index') }}" class="btn btn-secondary">Kembali</a>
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
                    <form action="{{ isset($tim) ? route('penetapan_tim_penyusun.update', $tim->id) : route('penetapan_tim_penyusun.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if (isset($tim))
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="nama_PIC" class="form-label fw-bold">Nama PIC</label>
                            <input type="text" name="nama_PIC" id="nama_PIC" class="form-control"
                                value="{{ old('nama_PIC', $tim->nama_PIC ?? '') }}" required>
                            @error('nama_PIC')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kriteria_id" class="form-label fw-bold">Kriteria Tugas</label>
                            <select name="kriteria_id" id="kriteria_id" class="form-select" onchange="toggleCustomKriteria()">
                                <option value="" disabled selected>Pilih Kriteria</option>
                                @foreach($allKriterias as $kriteria)
                                    <option value="{{ $kriteria->id }}" {{ old('kriteria', $tim->kriteria_id ?? '') == $kriteria->id ? 'selected' : '' }}>C.{{ $kriteria->id ." ". $kriteria->nama_kriteria }}</option>
                                @endforeach
                                {{-- <option value="lainnya">Lainnya</option> --}}
                            </select>
                            {{-- <input type="text" name="custom_kriteria" id="custom_kriteria" class="form-control mt-2 d-none"
                                placeholder="Masukkan kriteria lainnya">
                            @error('kriteria')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror --}}
                        </div>

                        <div class="mb-3">
                            <label for="surat_tugas" class="form-label" style="font-weight: bold">Upload Surat Tugas</label>
                            <input type="file" name="surat_tugas" id="surat_tugas" class="form-control"
                                accept=".pdf,.doc,.docx,.xls,.xlsx" {{ isset($tim) ? '' : 'required' }}>
                            <small class="form-text text-muted" style="color: red;">Format yang diizinkan: PDF, DOC, DOCX</small>
                            @error('surat_tugas')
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

    {{-- <script>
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
    </script> --}}
@endsection

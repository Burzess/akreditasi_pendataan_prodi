@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="container mt-2">
            <h1 class="h1">{{ isset($identitasTimPenyusun) ? 'Edit Tim Penyusun' : 'Tambah Tim Penyusun' }}</h1>

            <div class="d-flex justify-content-between align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Penetapan Tim Penyusun</li>
                    </ol>
                </nav>
                <a href="{{ route('identitas_tim_penyusun.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
            <hr>

            <div class="card shadow-lg">
                <div class="card-body">
                    <form
                        action="{{ isset($identitasTimPenyusun) ? route('identitas_tim_penyusun.update', $identitasTimPenyusun->id) : route('identitas_tim_penyusun.store') }}"
                        method="POST">
                        @csrf
                        @if(isset($identitasTimPenyusun))
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-bold">Nama</label>
                            <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" 
                                   value="{{ isset($identitasTimPenyusun) ? $identitasTimPenyusun->nama : old('nama') }}" required>
                            @error('nama')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="NIP" class="form-label fw-bold">NIP</label>
                            <input type="text" name="NIP" id="NIP" class="form-control @error('NIP') is-invalid @enderror" 
                                   value="{{ isset($identitasTimPenyusun) ? $identitasTimPenyusun->NIP : old('NIP') }}" required>
                            @error('NIP')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jabatan" class="form-label fw-bold">Jabatan</label>
                            <input type="text" name="jabatan" id="jabatan" class="form-control @error('jabatan') is-invalid @enderror" 
                                   value="{{ isset($identitasTimPenyusun) ? $identitasTimPenyusun->jabatan : old('jabatan') }}" required>
                            @error('jabatan')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary">{{ isset($identitasTimPenyusun) ? 'Update' : 'Simpan' }}</button>
                            <button type="reset" class="btn btn-warning">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
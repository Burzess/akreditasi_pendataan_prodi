@extends('layouts.app')

@section('title', 'Profil Unit Pengelola Program Studi')

@section('content')
    <div class="container mt-3">
        <h1 class="mb-3" style="color: goldenrod;">Profil Unit Pengelola Program Studi</h1>

        <!-- Breadcrumb -->

        <div class="d-flex justify-content-between align-items-center">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('laporan_evaluasi_diri') }}">Laporan Evaluasi Diri</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profil Unit</li>
                </ol>
            </nav>
            <a href="{{ route('laporan_evaluasi_diri') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <hr>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @php
            $fields = [
                'sejarah' => 'Sejarah Unit Pengelola Program Studi',
                'visi_misi' => 'Visi, Misi, Tujuan, Strategi, dan Tata Nilai',
                'organisasi_tata_kerja' => 'Organisasi dan Tata Kerja',
                'mahasiswa_lulusan' => 'Mahasiswa dan Lulusan',
                'dosen_tenaga' => 'Dosen dan Tenaga Kependidikan',
                'keuangan_sarana' => 'Keuangan dan Sarana',
                'sistem_mutu' => 'Sistem Penjaminan Mutu',
                'kinerja_unit' => 'Kinerja Unit Pengelola Program Studi dan Program Studi yang Diakreditasi',
            ];
        @endphp

        @foreach ($fields as $field => $label)
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                    <p style="font-weight: bold">{{ $label }}</p>
                    <div>
                        @if ($profilUnit && isset($profilUnit->metadata[$field]))
                            <small>Dibuat oleh: {{ $profilUnit->metadata[$field]['created_by'] }} pada
                                {{ \Carbon\Carbon::parse($profilUnit->metadata[$field]['created_at'])->translatedFormat('l, F j, Y') }}</small>
                            @if (isset($profilUnit->metadata[$field]['updated_at']) &&
                                    $profilUnit->metadata[$field]['created_at'] != $profilUnit->metadata[$field]['updated_at']
                            )
                                <br>
                                <small>Terakhir diperbarui oleh: {{ $profilUnit->metadata[$field]['updated_by'] }} pada
                                    {{ \Carbon\Carbon::parse($profilUnit->metadata[$field]['updated_at'])->translatedFormat('l, F j, Y') }}</small>
                            @endif
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div id="preview-{{ $field }}">
                        <p class="text-center">{!! $profilUnit?->$field ?? 'Data belum tersedia.' !!}</p>
                        <div class="d-flex justify-content-end">
                            <button onclick="editField('{{ $field }}')" class="btn btn-primary">
                                {{ $profilUnit?->$field != null ? 'Edit' : 'Create' }}
                            </button>
                        </div>
                    </div>
                    <div id="form-{{ $field }}" style="display: none;">
                        <form
                            action="{{ $profilUnit ? route('profil_unit.update', $profilUnit->id) : route('profil_unit.store') }}"
                            method="POST">
                            @csrf
                            @if ($profilUnit)
                                @method('PUT')
                            @endif
                            <textarea id="textarea-{{ $field }}" name="{{ $field }}" class="form-control">{{ $profilUnit?->$field ?? '' }}</textarea>
                            <div class="d-flex justify-content-end gap-2">
                                <button type="submit" class="btn btn-success mt-2">Simpan</button>
                                <button type="button" onclick="cancelEdit('{{ $field }}')"
                                    class="btn btn-secondary mt-2">Batal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @foreach ($fields as $field => $label)
                ClassicEditor
                    .create(document.querySelector('#textarea-{{ $field }}'), {
                        toolbar: ['undo', 'redo', 'heading', 'bold', 'italic', 'bulletedList', 'numberedList',
                            'outdent', 'indent'
                        ]
                    })
                    .catch(error => {
                        console.error(error);
                    });
            @endforeach
        });

        function editField(field) {
            document.getElementById('preview-' + field).style.display = 'none';
            document.getElementById('form-' + field).style.display = 'block';
        }

        function cancelEdit(field) {
            document.getElementById('form-' + field).style.display = 'none';
            document.getElementById('preview-' + field).style.display = 'block';
        }
    </script>
@endsection

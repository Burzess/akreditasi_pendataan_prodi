@extends('layouts.app')

@section('title', 'Jadwal Kegiatan')

@section('content')
    @include('components.nav_pelaksanaan_penyusunan')
    <!-- Breadcrumb -->

    <div class="container mt-3">
        <h1 class="mb-3" style="color: goldenrod;">Jadwal Kegiatan</h1>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Kerangka</a></li>
                <li class="breadcrumb-item"><a href="#">Pelaksanaan Penyusunan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Jadwal Kegiatan</li>
            </ol>
        </nav>
        <hr>
        {{-- Alert Success --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-3 mt-4">
            <a href="{{ route('jadwal_kegiatan.create') }}" class="btn btn-success">Tambah Jadwal</a>
        </div>

        <table class="table table-bordered" id="tasksTable">
            <thead style="background-color: #0d6efd; color: white; text-align: center;">
                <tr style="align-content :center">
                    <th style="width: 7%">No</th>
                    <th style="width: 60%">Nama Jadwal</th>
                    <th>File Jadwal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        @if ($jadwalKegiatan->count() > 0)
            <tbody>
                @foreach ($jadwalKegiatan as $jadwal)
                    <tr>
                        <td style="text-align:center">
                            {{ $loop->iteration + ($jadwalKegiatan->currentPage() - 1) * $jadwalKegiatan->perPage() }}</td>
                        <td>{{ $jadwal->judul }}</td>
                        <td class="text-center">
                            <!-- Tombol untuk membuka modal -->
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                data-bs-target="#previewModal{{ $jadwal->id }}">
                                Lihat Jadwal
                            </button>

                            <!-- Modal -->
                            <div class="modal fade" id="previewModal{{ $jadwal->id }}" tabindex="-1"
                                aria-labelledby="previewModalLabel{{ $jadwal->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="previewModalLabel{{ $jadwal->id }}">
                                                Preview File: {{ $jadwal->judul }}
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <!-- Tampilkan file -->
                                            @if (Str::endsWith($jadwal->file_jadwal, ['.pdf']))
                                                <!-- Preview PDF -->
                                                <iframe src="{{ asset('storage/' . $jadwal->file_jadwal) }}" frameborder="0"
                                                    style="width: 100%; height: 500px;"></iframe>
                                            @elseif (Str::endsWith($jadwal->file_jadwal, ['.jpg', '.jpeg', '.png', '.gif']))
                                                <!-- Preview Gambar -->
                                                <img src="{{ asset('storage/' . $jadwal->file_jadwal) }}" alt="Preview"
                                                    style="width: 100%; max-height: 500px; object-fit: contain;">
                                            @else
                                                <!-- File lainnya -->
                                                <p>Pratinjau tidak tersedia untuk file ini. <a
                                                        href="{{ asset('storage/' . $jadwal->file_jadwal) }}" target="_blank">Download
                                                        File</a></p>
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <!-- Tombol Edit -->
                            <a href="{{ route('jadwal_kegiatan.edit', $jadwal->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('jadwal_kegiatan.destroy', $jadwal->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus jadwal ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        @else
            <tr>
                <td colspan="4" class="text-center">Tidak ada jadwal kegiatan tersedia.</td>
            </tr>
        @endif
        </table>

        <div class="d-flex justify-content-center">
            {{ $jadwalKegiatan->onEachSide(1)->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'kriteria')

@section('content')
    @include('components.nav_kriteria')

    <h1 class="mb-3 mt-2">PELAKSANAAN</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="#">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item"><a href="#">Kriteria</a></li>
            <li class="breadcrumb-item"><a href="{{ route('kriteria.c1.index')}}">C.1</a></li>
            <li class="breadcrumb-item active" aria-current="page">Penetapan</li    >
        </ol>
    </nav>
    <hr>
    <div class="container mt-4">

        {{-- IKU --}}
        <table class="table table-bordered" id="tasksTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Keterangan</th>
                    <th>Target</th>
                    <th>Capaian</th>
                    <th>Dirubah oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- @forelse ($ikus as $iku)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $iku->keterangan }}</td>
                    <td>{{ $iku->target }}</td>
                    <td>{{ $iku->capaian }}</td>
                    <td>{{ $iku->created_by?->name ?? 'Tidak diketahui' }}</td>
                    <td>
                        <a href="#" class="btn btn-warning btn-sm">Edit</a>

                        <form action="#" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin?')">Hapus</button>
                        </form>
                    </td>
                </tr> --}}
                {{-- @empty --}}
                <tr>
                    <td colspan="6" class="text-center">Data IKU tidak tersedia.</td>
                </tr>
                {{-- @endforelse --}}
            </tbody>
        </table>

        {{-- IKT --}}
        <table class="table table-bordered" id="tasksTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Keterangan</th>
                    <th>Target</th>
                    <th>Capaian</th>
                    <th>Dirubah oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- @foreach ($ikt as $ikt)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $ikt->keterangan }}</td>
                        <td>{{ $ikt->target }}</td>
                        <td>{{ $ikt->capaian }}</td>
                        <td>{{ $ikt->created_by?->name ?? 'Tidak diketahui' }}</td>
                        <td>
                            <a href="#" class="btn btn-warning btn-sm">Edit</a>

                            <form action="#" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach --}}
                <tr>
                    <td colspan="6" class="text-center">Data IKU tidak tersedia.</td>
                </tr>
            </tbody>
        </table>

        {{-- upload dok --}}
        <div class="container mt-4">
            <div class="card">
                <!-- Card Header -->
                <div class="card-header" style="background-color: #1795a5; color: white;">
                    <h2>Upload Dokumen</h2>
                </div>
                <div class="card-body">
                    <form action="#" method="POST" enctype="multipart/form-data">
                        <!-- Upload SOP -->
                        <div class="mb-3">
                            <label for="rentra" class="form-label fw-bold">SOP</label>
                            <input type="file" class="form-control" id="rentra" name="sop" accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png,.xls" required>
                            <small class="form-text text-danger">.pdf, .doc, .docx, .ppt, .pptx, .jpg, .jpeg, .png, .xls</small>
                        </div>

                        <!-- Upload RENOP -->
                        <div class="mb-3">
                            <label for="renop" class="form-label fw-bold">Laporan Pelaksana</label>
                            <input type="file" class="form-control" id="renop" name="lap_pelaksana" accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png,.xls" required>
                            <small class="form-text text-danger">.pdf, .doc, .docx, .ppt, .pptx, .jpg, .jpeg, .png, .xls</small>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    {{-- <div class="d-flex justify-content-between align-items-center mb-3 mt-4">
        <a href="{{ route('penetapan_tim_penyusun.create') }}" class="btn btn-success mb-3">Tambah Data</a>
        <input type="text" id="searchInput" class="form-control w-25" placeholder="Cari tim..." onkeyup="searchTasks()">
    </div> --}}

@endsection

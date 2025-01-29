@extends('layouts.app')

@section('title', 'Tim Penyusun')

@section('content')

    <h1 class="mt-2">Tim Penyusun</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboar</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tim Penyusun</li>
        </ol>
    </nav>
    <hr>
    <div class="d-flex justify-content-between align-items-center mb-3 mt-4">
        <a href="{{ route('identitas_tim_penyusun.create') }}" class="btn btn-success">Tambah Anggota</a>
    </div>

    <table class="table table-bordered" id="tasksTable">
        <thead style="background-color: #0d6efd; color: white; text-align: center;">
            <tr style="align-content :center">
                <th>No</th>
                <th>Nama</th>
                <th>NIP</th>
                <th>Kriteria</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($identitasTimPenyusuns as $anggota)
                <tr>
                    <td style="text-align:center">
                        {{ $loop->iteration + ($identitasTimPenyusuns->currentPage() - 1) * $identitasTimPenyusuns->perPage() }}</td>
                    <td>{{ $anggota->nama }}</td>
                    <td>{{ $anggota->NIP }}</td>
                    <td>{{ $anggota->jabatan }}</td>
                    <td>
                        <a href="{{ route('identitas_tim_penyusun.edit', $anggota->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('identitas_tim_penyusun.destroy', $anggota->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Menampilkan navigasi pagination -->
    <div class="d-flex justify-content-center">
        {{ $identitasTimPenyusuns->onEachSide(1)->links('pagination::bootstrap-4') }}
    </div>
@endsection

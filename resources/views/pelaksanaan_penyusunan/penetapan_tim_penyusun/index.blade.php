@extends('layouts.app')

@section('title', 'Daftar Tim Penyusun')

@section('content')

    @include('components.nav_pelaksanaan_penyusunan')

    <h1>Daftar Tim Penyusun</h1>
    <a href="{{ route('penetapan_tim_penyusun.create') }}" class="btn btn-primary mb-3">Tambah Data</a>

    {{-- Alert success --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Alert error --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama PIC</th>
                <th>Kriteria</th>
                <th>Surat Tugas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($timPenyusuns as $tim)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $tim->nama_PIC }}</td>
                    <td>{{ $tim->kriteria }}</td>
                    <td>{{ $tim->surat_tugas }}</td>
                    <td>
                        <a href="{{ route('penetapan_tim_penyusun.edit', $tim) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('penetapan_tim_penyusun.destroy', $tim) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection

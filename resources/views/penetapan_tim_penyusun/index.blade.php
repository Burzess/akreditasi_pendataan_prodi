@extends('layouts.app')

@section('title', 'Daftar Tim Penyusun')

@section('content')
    @include('components.nav_pelaksanaan_penyusunan')

    <h1 class="mb-3 mt-2">Daftar Tim Penyusun</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Kerangka</a></li>
            <li class="breadcrumb-item"><a href="#">Pelaksanaan Penyusunan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Daftar Tim Penyusun</li>
        </ol>
    </nav>
    <hr>

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3 mt-4">
        <a href="{{ route('penetapan_tim_penyusun.create') }}" class="btn btn-success mb-3">Tambah Data</a>
        <input type="text" id="searchInput" class="form-control w-25" placeholder="Cari tim..." onkeyup="searchTasks()">
    </div>

    <table class="table table-bordered" id="tasksTable">
        <thead class="text-center">
            <tr>
                <th>No</th>
                <th style="width: 25%;">Nama PIC</th>
                <th style="width: 20%;">Kriteria</th>
                <th>Surat Tugas</th>
                <th>Dibuat Oleh</th>
                <th>Diperbarui Oleh</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($timPenyusuns as $tim)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $tim->nama_PIC }}</td>
                    <td>{{ $tim->kriteria->nama_kriteria }}</td>
                    <td class="text-center">
                        <a href="{{ asset('storage/' . $tim->surat_tugas) }}" class="btn btn-info btn-sm" target="_blank">
                            Lihat Surat Tugas
                        </a>
                    </td>
                    <td class="text-center">{{ $tim->createdBy?->name ?? 'Tidak diketahui' }}</td>
                    <td>{{ $tim->createdBy?->name ?? 'Tidak diketahui' }}</td>
                    <td class="text-center">
                        <a href="{{ route('penetapan_tim_penyusun.edit', $tim->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('penetapan_tim_penyusun.destroy', $tim->id) }}" method="POST" class="d-inline">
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

    <!-- Menampilkan navigasi pagination -->
    <div class="d-flex justify-content-center">
        {{ $timPenyusuns->onEachSide(1)->links('pagination::bootstrap-4') }}
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var fileModal = document.getElementById('fileModal');
            fileModal.addEventListener('show.bs.modal', function(event) {
                var button = event.relatedTarget;
                var filePath = button.getAttribute('data-file');

                var fileExtension = filePath.split('.').pop().toLowerCase();
                var contentHtml = '';

                if (fileExtension === 'pdf') {
                    contentHtml = '<iframe src="' + filePath + '" width="100%" height="500px"></iframe>';
                } else if (fileExtension === 'docx' || fileExtension === 'doc') {
                    console.log(filePath)
                    // contentHtml = '<embed src="' + filePath + '" width="100%" height="500px">';
                    contentHtml = '<iframe src="https://docs.google.com/gview?url=' + filePath +
                        '&embedded=true" width="100%" height="500px"></iframe>';
                } else if (fileExtension === 'xlsx' || fileExtension === 'csv') {
                    contentHtml = '<iframe src="https://docs.google.com/gview?url=' + filePath +
                        '&embedded=true" width="100%" height="500px"></iframe>';
                } else {
                    contentHtml = '<p>File tidak dapat ditampilkan.</p>';
                }

                document.getElementById('fileContent').innerHTML = contentHtml;
        //     });
        

        function searchTasks() {
            const query = document.getElementById('searchInput').value;
            fetch(`/pencarian-tim?query=${query}`)
                .then(response => response.text())
                .then(data => {
                    // Hanya update bagian body tabel
                    document.querySelector('#tasksTable tbody').innerHTML = data;
                });
        }
    </script>

@endsection

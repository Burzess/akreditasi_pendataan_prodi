@extends('layouts.app')

@section('title', 'Pembagian Tugas')

@section('content')
    @include('components.nav_pelaksanaan_penyusunan')

    <h1 class="mt-2">Pembagian Tugas</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Kerangka</a></li>
            <li class="breadcrumb-item"><a href="#">Pelaksanaan Penyusunan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pembagian Tugas</li>
        </ol>
    </nav>
    <hr>
    
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3 mt-4">
        <a href="{{ route('pembagian_tugas.create') }}" class="btn btn-success">Tambah Tugas</a>
        <input type="text" id="searchInput" class="form-control w-25" placeholder="Cari tugas..."
            onkeyup="searchTasks()">
    </div>

    <table class="table table-bordered" id="tasksTable">
        <thead style="background-color: #0d6efd; color: white; text-align: center;">
            <tr style="align-content :center">
                <th>No</th>
                <th>Nama PIC</th>
                <th>Nama Anggota</th>
                <th>Kriteria</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pembagian_tugas as $tugas)
                <tr>
                    <td style="text-align:center">
                        {{ $loop->iteration + ($pembagian_tugas->currentPage() - 1) * $pembagian_tugas->perPage() }}</td>
                    <td>{{ $tugas->nama_PIC }}</td>
                    <td>{{ $tugas->nama_anggota }}</td>
                    <td>C.{{ $tugas->kriteria->id. " " . $tugas->kriteria->nama_kriteria }}</td>
                    <td>
                        <a href="{{ route('pembagian_tugas.edit', $tugas->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('pembagian_tugas.destroy', $tugas->id) }}" method="POST" class="d-inline">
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
        {{ $pembagian_tugas->onEachSide(1)->links('pagination::bootstrap-4') }}
    </div>


    <script>
        // document.getElementById('searchInput').addEventListener('input', function() {
        //     const filter = this.value.toLowerCase();
        //     const rows = document.querySelectorAll('#tasksTable tbody tr');

        //     rows.forEach(row => {
        //         const text = row.textContent.toLowerCase();
        //         row.style.display = text.includes(filter) ? '' : 'none';
        //     });
        // });

        function searchTasks() {
            const query = document.getElementById('searchInput').value;
            fetch(`/pencarian-tugas?query=${query}`)
                .then(response => response.text())
                .then(data => {
                    // Hanya update bagian body tabel
                    document.querySelector('#tasksTable tbody').innerHTML = data;
                });
        }
    </script>


@endsection

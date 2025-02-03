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
    </div>

    <table class="table table-bordered" id="tasksTable">
        <thead style="background-color: #0d6efd; color: white; text-align: center;">
            <tr>
                <th>No</th>
                <th>Nama PIC</th>
                <th>Nama Anggota</th>
                <th>Kriteria</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
@endsection

@section('scripts')
    <!-- DataTables Scripts -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#tasksTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('pembagian_tugas.data') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'nama_PIC', name: 'nama_PIC' },
                    { data: 'nama_anggota', name: 'nama_anggota' },
                    { data: 'kriteria', name: 'kriteria' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
            });
        });
    </script>
@endsection

@extends('layouts.app')

@section('title', 'Daftar Tim Penyusun')

@section('content')

    @include('components.nav_pelaksanaan_penyusunan')

    <h1>Daftar Tim Penyusun</h1>
    <a href="{{ route('penetapan_tim_penyusun.create') }}" class="btn btn-primary mb-3">Tambah Data</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama PIC</th>
                <th>Kriteria</th>
                <th>Surat Tugas</th>
                <th>Dibuat Oleh</th>
                <th>Diperbarui Oleh</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($timPenyusuns as $tim)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $tim->nama_PIC }}</td>
                    <td>{{ $tim->kriteria }}</td>
                    <td>
                        <a href="#" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#fileModal"
                            data-file="{{ asset('storage/surat_tugas/' . $tim->surat_tugas) }}">
                            Lihat Surat Tugas
                        </a>
                    </td>
                    <td>{{ $tim->createdBy?->name ?? 'Tidak diketahui' }}</td>
                    <td>{{ $tim->updatedBy?->name ?? 'Tidak diketahui' }}</td>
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

    <div class="modal fade" id="fileModal" tabindex="-1" aria-labelledby="fileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="fileModalLabel">Surat Tugas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="fileContent"></div>
                </div>
            </div>
        </div>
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
            });
        });
    </script>

@endsection

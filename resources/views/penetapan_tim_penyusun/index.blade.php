@extends('layouts.app')

@section('title', 'Daftar Tim Penyusun')

@section('content')
    @include('components.nav_pelaksanaan_penyusunan')

    <!-- Breadcrumb -->
    <div class="container mt-3" style="max-width: 1090px;">
        <h1 class="mb-3" style="color: goldenrod;">Daftar Tim Penyusun</h1>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Kerangka</a></li>
                <li class="breadcrumb-item"><a href="#">Pelaksanaan Penyusunan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Daftar Tim Penyusun</li>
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
            <a href="{{ route('penetapan_tim_penyusun.create') }}" class="btn btn-success">Tambah Data</a>
        </div>

        <table class="table table-bordered" id="tasksTable">
            <thead style="background-color: #0d6efd; color: white; text-align: center;">
                <tr style="align-content :center">
                    <th style="width: 7%">No</th>
                    <th style="width: 25%;">Nama PIC</th>
                    <th style="width: 20%;">Kriteria</th>
                    <th>Surat Tugas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>

        <!-- Modal Preview File -->
        <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="previewModalLabel">Preview File</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <div id="file-preview-container">
                            <!-- Konten Preview File -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
                ajax: "{{ route('penetapan_tim_penyusun.data') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'nama_PIC',
                        name: 'nama_PIC'
                    },
                    {
                        data: 'kriteria',
                        name: 'kriteria'
                    },
                    {
                        data: 'surat_tugas',
                        name: 'surat_tugas',
                        render: function(data, type, row) {
                            if (data) {
                                return `<button type="button" class="btn btn-primary btn-sm" onclick="previewFile('${data}')">
                                Lihat Jadwal
                            </button>`;
                            }
                            return 'Tidak Ada File';
                        }
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                drawCallback: function(settings) {
                    console.log("Data fetched successfully.");
                    console.log("Lebar container setelah fetching data: " + $('.container').width());
                }
            });
            console.log("Lebar container sebelum fetching data: " + $('.container').width());
        });

        function previewFile(filePath) {
            let fileUrl = `{{ asset('storage/') }}/${filePath}`;
            let fileExtension = filePath.split('.').pop().toLowerCase();
            let previewContainer = document.getElementById('file-preview-container');

            previewContainer.innerHTML = '';

            if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(fileExtension)) {
                previewContainer.innerHTML = `<img src="${fileUrl}" class="img-fluid" alt="Preview Gambar">`;
            } else if (fileExtension === 'pdf') {
                previewContainer.innerHTML = `<iframe src="${fileUrl}" width="100%" height="500px"></iframe>`;
            } else {
                previewContainer.innerHTML =
                    `<p class="text-danger">Format file tidak didukung, silakan <a href="${fileUrl}" download>download file.</a></p>`;
            }

            $('#previewModal').modal('show');
        }
    </script>
@endsection

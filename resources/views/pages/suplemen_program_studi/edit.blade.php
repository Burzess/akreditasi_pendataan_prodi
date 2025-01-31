@extends('layouts.app')

@section('title', 'kriteria')

@section('content')
    <h1 class="mb-3 mt-2">SUPLEMEN PROGRAM STUDI</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="#">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item"><a href="#">Sumplemen Program Studi</a></li>
            <li class="breadcrumb-item active" aria-current="page">update</li>
        </ol>
    </nav>
    <hr>
    <div class="container mt-4">
        {{-- Tampilkan pesan error jika ada --}}
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        {{-- upload dok --}}
        <div class="cocol-md-12 mb-4">
            <div class="card">
                <!-- Card Header -->
                <div class="card-header" style="background-color: #1795a5; color: white;">
                    <h2>Update Data</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('suplemen_program_studi.update', ['id' => $suplemenProgramStudi->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="matakuliah" class="form-label fw-bold">Matakuliah</label>
                            <input type="file" class="form-control @error('matakuliah') is-invalid @enderror"
                                id="matakuliah" name="matakuliah" accept=".xlsx,.xls" placeholder="Kosongkan jika tidak ad update"
                                onchange="readExcelFile(event)">
                            <small class="form-text text-danger">.xlsx, .xls</small>
                            @error('matakuliah')
                                <div class="alert alert-danger" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Upload Dokumen MBKM -->
                        <div class="mb-3">
                            <label for="dokumen_MBKM" class="form-label fw-bold">Dokumen MBKM</label>
                            <input type="file" class="form-control @error('dokumen_MBKM') is-invalid @enderror"
                                id="dokumen_MBKM" name="dokumen_MBKM" accept=".pdf,.doc,.docx" placeholder="Kosongkan jika tidak ad update">
                            <small class="form-text text-danger">.pdf, .doc, .docx</small>
                            @error('dokumen_MBKM')
                                <div class="alert alert-danger" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Card untuk Pratinjau Excel -->
            <div class="card mt-4">
                <div class="card-header" style="background-color: #1795a5; color: white;">
                    <h2>Pratinjau Excel</h2>
                </div>
                <div class="card-body">
                    <table id="excelPreview" class="table table-striped"></table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function readExcelFile(event) {
            var file = event.target.files[0];
            var reader = new FileReader();
            reader.onload = function(event) {
                var data = event.target.result;
                var workbook = XLSX.read(data, {
                    type: 'binary'
                });

                var htmlstr = "";
                var htmlstr =
                    "<thead><tr><th>Semester</th><th>Nama Mata Kuliah</th><th>Teori</th><th>Praktikum</th><th>SKS</th><th>Keterangan</th></tr></thead><tbody>";
                workbook.SheetNames.forEach(function(sheetName) {
                    var XL_row_object = XLSX.utils.sheet_to_row_object_array(workbook.Sheets[sheetName]);
                    console.log(XL_row_object);

                    XL_row_object.forEach(function(row) {
                        htmlstr += "<tr>";
                        htmlstr += "<td>" + (row['Semester'] || "") + "</td>";
                        htmlstr += "<td>" + (row['Nama Mata Kuliah'] || "") + "</td>";
                        htmlstr += "<td style='text-align: center;'>" + (row['Teori'] || "") + "</td>";
                        htmlstr += "<td style='text-align: center;'>" + (row['Praktikum'] || "") + "</td>";
                        htmlstr += "<td style='text-align: center;'>" + (row['SKS'] || "") + "</td>";
                        htmlstr += "<td>" + (row['Keterangan'] || "") + "</td>";
                        htmlstr += "</tr>";
                    });
                });
                document.getElementById('excelPreview').innerHTML = htmlstr;
            };

            reader.onerror = function(event) {
                console.error("File could not be read! Code " + event.target.error.code);
            };

            reader.readAsBinaryString(file);
        }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.9/xlsx.full.min.js"></script>
@endsection

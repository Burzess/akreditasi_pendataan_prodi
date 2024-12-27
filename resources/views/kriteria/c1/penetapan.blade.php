@extends('layouts.app')

@section('title', 'kriteria')

@section('content')
    @include('components.nav_kriteria')

    <h1 class="mb-3 mt-2">PENETAPAN</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="#">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item"><a href="#">Kriteria</a></li>
            <li class="breadcrumb-item"><a href="{{ route('kriteria.c1.index')}}">C.1</a></li>
            <li class="breadcrumb-item active" aria-current="page">Penetapan</li>
        </ol>
    </nav>
    <hr>
    <div class="container mt-4">
        {{-- IKU --}}
        <div class="container mt-4">
            <div class="card">
                <div class="card-header" style="background-color: #4CAF50; color: white;">
                    <h2>IKU</h2>
                </div>
                <div class="card-body">
                    <form action="#" method="POST">
                        <!-- Keterangan (Textarea) -->
                        <div class="mb-3">
                            <label for="keterangan" class="form-label fw-bold">Keterangan</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Masukkan keterangan..."></textarea>
                        </div>

                        <!-- Target (Text) -->
                        <div class="mb-3">
                            <label for="target" class="form-label fw-bold">Target</label>
                            <input type="text" class="form-control" id="target" name="target" placeholder="Masukkan target...">
                        </div>

                        <!-- Capaian (Persentase) -->
                        <div class="mb-3">
                            <label for="capaian" class="form-label fw-bold">Capaian (%)</label>
                            <input type="number" class="form-control" id="capaian" name="capaian" placeholder="Masukkan capaian dalam persen" min="0" max="100">
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- IKT --}}
        <div class="container mt-4">
            <!-- Card Container -->
            <div class="card">
                <div class="card-header" style="background-color: #4c6baf; color: white;">
                    <h2>IKT</h2>
                </div>
                <div class="card-body">
                    <form action="#" method="POST">
                        <!-- Keterangan (Textarea) -->
                        <div class="mb-3">
                            <label for="keterangan" class="form-label fw-bold">Keterangan</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Masukkan keterangan..."></textarea>
                        </div>

                        <!-- Target (Text) -->
                        <div class="mb-3">
                            <label for="target" class="form-label fw-bold">Target</label>
                            <input type="text" class="form-control" id="target" name="target" placeholder="Masukkan target...">
                        </div>

                        <!-- Capaian (Persentase) -->
                        <div class="mb-3">
                            <label for="capaian" class="form-label fw-bold">Capaian (%)</label>
                            <input type="number" class="form-control" id="capaian" name="capaian" placeholder="Masukkan capaian dalam persen" min="0" max="100">
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- file lainnya --}}
        <div class="container mt-4">
            <!-- Card Container -->
            <div class="card">
                <!-- Card Header -->
                <div class="card-header" style="background-color: #af4c4c; color: white;">
                    <h2>Upload Dokumen</h2>
                </div>
                <div class="card-body">
                    <form action="#" method="POST" enctype="multipart/form-data">
                        <!-- Upload RENTRA -->
                        <div class="mb-3">
                            <label for="rentra" class="form-label fw-bold">RENTRA</label>
                            <input type="file" class="form-control" id="rentra" name="rentra" accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png,.xls" required>
                            <small class="form-text text-danger">.pdf, .doc, .docx, .ppt, .pptx, .jpg, .jpeg, .png, .xls</small>
                        </div>

                        <!-- Upload RENOP -->
                        <div class="mb-3">
                            <label for="renop" class="form-label fw-bold">RENOP</label>
                            <input type="file" class="form-control" id="renop" name="renop" accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png,.xls" required>
                            <small class="form-text text-danger">.pdf, .doc, .docx, .ppt, .pptx, .jpg, .jpeg, .png, .xls</small>
                        </div>

                        <!-- Upload SK Rektor/SK Dekan -->
                        <div class="mb-3">
                            <label for="sk_rektor_dekan" class="form-label fw-bold">SK Rektor/SK Dekan</label>
                            <input type="file" class="form-control" id="sk_rektor_dekan" name="sk_rektor_dekan" accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png,.xls" required>
                            <small class="form-text text-danger">.pdf, .doc, .docx, .ppt, .pptx, .jpg, .jpeg, .png, .xls</small>
                        </div>

                        <!-- Upload Standar Mutu -->
                        <div class="mb-3">
                            <label for="standar_mutu" class="form-label fw-bold">Standar Mutu</label>
                            <input type="file" class="form-control" id="standar_mutu" name="standar_mutu" accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png,.xls" required>
                            <small class="form-text text-danger">.pdf, .doc, .docx, .ppt, .pptx, .jpg, .jpeg, .png, .xls</small>
                        </div>

                        <!-- Button Kirim (ditempatkan di sebelah kanan) -->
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

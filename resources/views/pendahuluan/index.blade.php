@extends('layouts.app')

@section('title', 'Daftar Pendahuluan')

@section('content')
    <div class="container mt-3">
        <h1 class="mb-3" style="color: goldenrod;">Daftar Pendahuluan</h1>

        <!-- Breadcrumb -->
        <div class="d-flex justify-content-between align-items-center">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pendahuluan</li>
                </ol>
            </nav>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <hr>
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


        <div class="card mb-3">
            @if ($pendahuluan)
                <div class="card-header d-flex justify-content-between">
                    <div>
                        <small>Dibuat pada:
                            {{ \Carbon\Carbon::parse($pendahuluan->created_at)->translatedFormat('l, F j, Y') }}</small>
                        @if ($pendahuluan->updated_at != $pendahuluan->created_at)
                            <br>
                            <small>Terakhir diperbarui pada:
                                {{ \Carbon\Carbon::parse($pendahuluan->updated_at)->translatedFormat('l, F j, Y') }}</small>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <!-- Tampilkan data sebagai teks biasa -->
                    <div id="preview-{{ $pendahuluan->id }}">
                        <h4>Dasar Penyusunan:</h4>
                        <p>{!! $pendahuluan->dasar_penyusunan !!}</p>
                        <hr>
                        <h4>Tim Penyusun dan Tanggung Jawabnya:</h4>
                        <p>{!! $pendahuluan->tim_penyusun_dan_tanggung_jawabnya !!}</p>
                        <hr>
                        <h4>Mekanisme Kerja:</h4>
                        <p>{!! $pendahuluan->mekanisme_kerja !!}</p>
                        <div class="d-flex justify-content-end gap-2">
                        <button class="btn btn-primary" onclick="toggleForm({{ $pendahuluan->id }})">Ubah</button>
                        </div>
                    </div>

                    <!-- Form untuk mengedit data (disembunyikan secara default) -->
                    <form id="form-{{ $pendahuluan->id }}" class="d-none"
                        action="{{ route('pendahuluan.update', $pendahuluan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="dasar_penyusunan" class="form-label fw-bold">Dasar
                                Penyusunan</label>
                            <textarea id="dasar_penyusunan" name="dasar_penyusunan" class="form-control" rows="3">{{ $pendahuluan->dasar_penyusunan }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="tim_penyusun_dan_tanggung_jawabnya"
                                class="form-label fw-bold">Tim Penyusun dan Tanggung Jawabnya</label>
                            <textarea id="tim_penyusun_dan_tanggung_jawabnya" name="tim_penyusun_dan_tanggung_jawabnya"
                                class="form-control" rows="5">{{ $pendahuluan->tim_penyusun_dan_tanggung_jawabnya }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="mekanisme_kerja" class="form-label fw-bold">Mekanisme
                                Kerja</label>
                            <textarea id="mekanisme_kerja" name="mekanisme_kerja" class="form-control" rows="5">{{ $pendahuluan->mekanisme_kerja }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-success">Simpan</button>
                            <button type="button" class="btn btn-secondary"
                                onclick="toggleForm({{ $pendahuluan->id }}, true)">Batal</button>
                        </div>
                    </form>
                </div>
            @else
                <div class="card-body">
                    <h4 class="text-center mb-3 mt2">Tambah Pendahuluan Baru:</h4>
                    <form action="{{ route('pendahuluan.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="dasar_penyusunan" class="form-label fw-bold">Dasar Penyusunan</label>
                            <textarea id="dasar_penyusunan" name="dasar_penyusunan" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="tim_penyusun_dan_tanggung_jawabnya" class="form-label fw-bold">Tim Penyusun dan Tanggung Jawabnya</label>
                            <textarea id="tim_penyusun_dan_tanggung_jawabnya" name="tim_penyusun_dan_tanggung_jawabnya" class="form-control" rows="5"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="mekanisme_kerja" class="form-label fw-bold">Mekanisme Kerja</label>
                            <textarea id="mekanisme_kerja" name="mekanisme_kerja" class="form-control" rows="5"></textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-success">Simpan</button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        function toggleForm(id, cancel = false) {
            const preview = document.getElementById(`preview-${id}`);
            const form = document.getElementById(`form-${id}`);

            if (cancel) {
                form.classList.add('d-none');
                preview.classList.remove('d-none');
            } else {
                form.classList.remove('d-none');
                preview.classList.add('d-none');
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            ClassicEditor
                .create(document.querySelector('#dasar_penyusunan'))
                .catch(error => console.error(error));

            ClassicEditor
                .create(document.querySelector('#tim_penyusun_dan_tanggung_jawabnya'))
                .catch(error => console.error(error));

            ClassicEditor
                .create(document.querySelector('#mekanisme_kerja'))
                .catch(error => console.error(error));
        });
    </script>
@endsection

@extends('layouts.app')

@section('title', 'kriteria')

@section('content')
    <h1 class="mb-3 mt-2">SUPLEMEN PROGRAM STUDI</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="#">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item" active" aria-current="page">Sumplemen Program Studi</li>
        </ol>
    </nav>
    <hr>
    @if ($suplemenProgramStudis)
        <a href="{{ route('suplemen_program_studi.update', ['id' => $suplemenProgramStudis->id]) }}" class="btn btn-success mb-4">
            Perbarui
        </a>
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h2>Dokumen SUPLEMEN PROGRAM STUDI</h2>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th>Nama Dokumen</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>List Matakuliah</td>
                                <td>
                                    <button class="btn btn-primary btn-sm previewBtn"
                                        data-id="{{ $suplemenProgramStudis->matakuliahs }}">Preview</button>
                                </td>
                            </tr>
                            <tr>
                                <td>MBKM</td>
                                <td>
                                    <a href="{{ asset('storage/' . $suplemenProgramStudis->dokumen_MBKM) }}" target="_blank"
                                        class="btn btn-primary btn-sm">Preview</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Card untuk menampilkan detail mata kuliah -->
        <div class="container mt-4" style="display: none;" id="detailCard">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between">
                    <h2>Detail Mata Kuliah</h2>
                    <button type="button" class="btn btn-danger btn-sm" id="closeDetailCard">X</button>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th>Semester</th>
                                <th>Nama Mata Kuliah</th>
                                <th>Teori</th>
                                <th>Praktikum</th>
                                <th>SKS</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="detailBody">
                            {{-- Isi --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <script>
            window.location.href = '{{ route('suplemen_program_studi.create') }}';
        </script>
    @endif
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const previewButtons = document.querySelectorAll('.previewBtn');
            const detailCard = document.getElementById('detailCard');
            const detailBody = document.getElementById('detailBody');
            const closeButton = document.getElementById('closeDetailCard');

            // Tampilkan card detail saat tombol Preview diklik
            previewButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const data = JSON.parse(button.getAttribute('data-id'));
                    detailBody.innerHTML = '';

                    data.forEach(mk => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                    <td>${mk.semester}</td>
                    <td>${mk.nama_mata_kuliah}</td>
                    <td>${mk.teori}</td>
                    <td>${mk.praktikum || '-'}</td>
                    <td>${mk.sks}</td>
                    <td>${mk.keterangan}</td>
                `;
                        detailBody.appendChild(row);
                    });

                    detailCard.style.display = 'block';
                });
            });

            // Sembunyikan card detail saat tombol X diklik
            closeButton.addEventListener('click', function() {
                detailCard.style.display = 'none';
            });
        });
    </script>
@endsection

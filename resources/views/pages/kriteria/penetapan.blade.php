@extends('layouts.app')

@section('title', 'Kriteria')

@section('content')
    @include('components.nav_kriteria')

    <h1 class="mb-3 mt-2">PENETAPAN</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="#">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item"><a href="{{ route('kriteria.show', $kriteriaId)}}">Kriteria C.{{ $kriteriaId }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Penetapan</li>
        </ol>
    </nav>
    <hr>

    {{-- Alert Success --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Alert Error --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <style>
        .step {
            display: none;
        }

        .step.active {
            display: block;
        }
    </style>

    <div class="container mt-4">
        @if ($penetapan)
            <div class="row">
                <!-- Tabel IKU -->
                <div class="col-md-12 mb-4">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h2>Data IKU</h2>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead class="bg-dark text-white">
                                    <tr>
                                        <th>Keterangan</th>
                                        <th>Target</th>
                                        <th>Capaian</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($penetapan->iku)
                                        <tr>
                                            <td>{{ $penetapan->iku->keterangan }}</td>
                                            <td>{{ $penetapan->iku->target }}</td>
                                            <td>{{ $penetapan->iku->capaian }}%</td>
                                        </tr>
                                    @else
                                        <tr>
                                            <td colspan="3" class="text-center">Data IKU belum tersedia</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('penetapan.edit', ['kriteria_id' => $penetapan->kriteria_id, 'penetapan' => $penetapan->id, 'section' => 'iku']) }}" class="btn btn-primary" style="font-weight:bold;">Edit IKU</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabel IKT -->
                <div class="col-md-12 mb-4">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h2>Data IKT</h2>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead class="bg-dark text-white">
                                    <tr>
                                        <th>Keterangan</th>
                                        <th>Target</th>
                                        <th>Capaian</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($penetapan->IKT)
                                        <tr>
                                            <td>{{ $penetapan->IKT->keterangan }}</td>
                                            <td>{{ $penetapan->IKT->target }}</td>
                                            <td>{{ $penetapan->IKT->capaian }}%</td>
                                        </tr>
                                    @else
                                        <tr>
                                            <td colspan="3" class="text-center">Data IKT belum tersedia</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('penetapan.edit', ['kriteria_id' => $penetapan->kriteria_id, 'penetapan' => $penetapan->id, 'section' => 'ikt']) }}" class="btn btn-success" style="font-weight:bold;">Edit IKT</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dokumen Penetapan -->
                <div class="col-md-12 mb-4">
                    <div class="card">
                        <div class="card-header bg-danger text-white">
                            <h2>Dokumen Penetapan</h2>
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
                                        <td>RENTRA</td>
                                        <td>
                                            <a href="{{ asset('storage/'. $penetapan->RENTRA) }}"
                                                target="_blank" class="btn btn-primary">Preview</a>
                                            <a href="{{ route('penetapan.edit', ['kriteria_id' => $penetapan->kriteria_id, 'penetapan' => $penetapan->id, 'section' => 'dokumen']) }}" class="btn btn-warning">Edit Dokumen</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>RENOP</td>
                                        <td>
                                            <a href="{{ asset('storage/'. $penetapan->RENOP) }}"
                                                target="_blank" class="btn btn-primary">Preview</a>
                                            <a href="{{ route('penetapan.edit', ['kriteria_id' => $penetapan->kriteria_id, 'penetapan' => $penetapan->id, 'section' => 'dokumen']) }}" class="btn btn-warning">Edit Dokumen</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>SK Rektor/SK Dekan</td>
                                        <td>
                                            <a href="{{ asset('storage/'. $penetapan->SK) }}"
                                                target="_blank" class="btn btn-primary">Preview</a>
                                                <a href="{{ route('penetapan.edit', ['kriteria_id' => $penetapan->kriteria_id, 'penetapan' => $penetapan->id, 'section' => 'dokumen']) }}" class="btn btn-warning">Edit Dokumen</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Standar Mutu</td>
                                        <td>
                                            <a href="{{ asset('storage/'. $penetapan->standar_mutu) }}"
                                                target="_blank" class="btn btn-primary">Preview</a>
                                                <a href="{{ route('penetapan.edit', ['kriteria_id' => $penetapan->kriteria_id, 'penetapan' => $penetapan->id, 'section' => 'dokumen']) }}" class="btn btn-warning">Edit Dokumen</a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <script>
                window.location.href = '{{ route("penetapan.create", ['kriteria_id' => $kriteriaId]) }}';
            </script>
        @endif
    </div>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const steps = document.querySelectorAll('.step');
            let currentStep = 0;

            // Tampilkan langkah pertama
            function showStep(index) {
                steps.forEach((step, i) => step.classList.toggle('active', i === index));
            }

            // Tombol Next
            document.querySelectorAll('#nextStep').forEach(button => {
                button.addEventListener('click', () => {
                    if (currentStep < steps.length - 1) {
                        currentStep++;
                        showStep(currentStep);
                    }
                });
            });

            // Tombol Previous
            document.querySelectorAll('#prevStep').forEach(button => {
                button.addEventListener('click', () => {
                    if (currentStep > 0) {
                        currentStep--;
                        showStep(currentStep);
                    }
                });
            });

            showStep(currentStep); // Tampilkan langkah awal
        });
    </script>
@endsection

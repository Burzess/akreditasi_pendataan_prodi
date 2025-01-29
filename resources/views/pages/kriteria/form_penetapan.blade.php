@extends('layouts.app')

@section('title', 'Kriteria')

@section('content')
    @include('components.nav_kriteria')

    <h1 class="mb-3 mt-2">PENETAPAN</h1>
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Struktur Laporan</a></li>
            <li class="breadcrumb-item"><a href="{{ route('laporan_evaluasi_diri')}}">Laporan Evaluasi Diri</a></li>
            <li class="breadcrumb-item"><a href="{{ route('kriteria.show', $kriteria_id)}}">Kriteria C.{{ $kriteria_id }}</a></li>
            <li class="breadcrumb-item">Penetapan</li>
            <li class="breadcrumb-item active" aria-current="page">Create</li>
        </ol>
    </nav>
    <hr>

    <style>
        .step {
            display: none;
        }

        .step.active {
            display: block;
        }
    </style>

    <div class="container mt-4">
        @if (session()->has('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <form id="multiStepForm" action="{{ route('penetapan.store', $kriteria_id) }}" method="POST"
            enctype="multipart/form-data">
            @csrf

            <!-- Step 1: IKU -->
            <div class="step active">
                <div class="card">
                    <div class="card-header" style="background-color: #4CAF50; color: white;">
                        <h2>IKU</h2>
                    </div>
                    <div class="card-body">
                        <!-- Keterangan -->
                        <div class="mb-3">
                            <label for="keterangan_iku" class="form-label fw-bold">Keterangan</label>
                            <textarea class="form-control" id="keterangan_iku" name="keterangan_iku" rows="3"
                                placeholder="Masukkan keterangan..."></textarea>
                        </div>

                        <!-- Target -->
                        <div class="mb-3">
                            <label for="target_iku" class="form-label fw-bold">Target</label>
                            <input type="text" class="form-control" id="target_iku" name="target_iku"
                                placeholder="Masukkan target...">
                        </div>

                        <!-- Capaian -->
                        <div class="mb-3">
                            <label for="capaian_iku" class="form-label fw-bold">Capaian (%)</label>
                            <input type="number" class="form-control" id="capaian_iku" name="capaian_iku"
                                placeholder="Masukkan capaian dalam persen" min="0" max="100">
                        </div>
                        <button type="button" class="btn btn-primary float-end" id="nextStep">Next</button>
                    </div>
                </div>
            </div>

            <!-- Step 2: IKT -->
            <div class="step">
                <div class="card">
                    <div class="card-header" style="background-color: #4c6baf; color: white;">
                        <h2>IKT</h2>
                    </div>
                    <div class="card-body">
                        <!-- Keterangan -->
                        <div class="mb-3">
                            <label for="keterangan_ikt" class="form-label fw-bold">Keterangan</label>
                            <textarea class="form-control" id="keterangan_ikt" name="keterangan_ikt" rows="3"
                                placeholder="Masukkan keterangan..."></textarea>
                        </div>

                        <!-- Target -->
                        <div class="mb-3">
                            <label for="target_ikt" class="form-label fw-bold">Target</label>
                            <input type="text" class="form-control" id="target_ikt" name="target_ikt"
                                placeholder="Masukkan target...">
                        </div>

                        <!-- Capaian -->
                        <div class="mb-3">
                            <label for="capaian_ikt" class="form-label fw-bold">Capaian (%)</label>
                            <input type="number" class="form-control" id="capaian_ikt" name="capaian_ikt"
                                placeholder="Masukkan capaian dalam persen" min="0" max="100">
                        </div>
                        <button type="button" class="btn btn-secondary" id="prevStep">Previous</button>
                        <button type="button" class="btn btn-primary float-end" id="nextStep">Next</button>
                    </div>
                </div>
            </div>

            <!-- Step 3: Upload Dokumen -->
            <div class="step">
                <div class="card">
                    <div class="card-header" style="background-color: #af4c4c; color: white;">
                        <h2>Upload Dokumen</h2>
                    </div>
                    <div class="card-body">
                        <!-- Upload Fields -->
                        <div class="mb-3">
                            <label for="RENTRA" class="form-label fw-bold">RENTRA</label>
                            <input type="file" class="form-control" id="RENTRA" name="RENTRA" required accept=".pdf, .doc, .docx">
                        </div>

                        <div class="mb-3">
                            <label for="RENOP" class="form-label fw-bold">RENOP</label>
                            <input type="file" class="form-control" id="RENOP" name="RENOP" required accept=".pdf, .doc, .docx">
                        </div>

                        <div class="mb-3">
                            <label for="SK" class="form-label fw-bold">SK Rektor/SK Dekan</label>
                            <input type="file" class="form-control" id="SK" name="SK" required accept=".pdf, .doc, .docx">
                        </div>

                        <div class="mb-3">
                            <label for="standar_mutu" class="form-label fw-bold">Standar Mutu</label>
                            <input type="file" class="form-control" id="standar_mutu" name="standar_mutu" required accept=".pdf, .doc, .docx">
                        </div>

                        <button type="button" class="btn btn-secondary" id="prevStep">Previous</button>
                        <button type="submit" class="btn btn-success float-end">Submit</button>
                    </div>
                </div>
            </div>
        </form>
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

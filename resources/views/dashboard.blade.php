@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex align-items-center">
        <img src="{{ asset('Asset/Img/logo_itats.png') }}" alt="Logo"
            style="width: 140px; height: auto; margin-right: 0px;">
        <div>
            <h2>REPODIGI-LED INFOR</h2>
            <p style="margin: 0;">
                Aplikasi Penyimpanan Digital Terpusat LAPORAN EVALUASI DIRI<br>
                JURUSAN TEKNIK INFORMATIKA<br>
                FAKULTAS TEKNIK ELEKTRO DAN TEKNOLOGI INFORMASI<br>
                INSTITUT TEKNOLOGI ADHI TAMA SURABAYA
            </p>
        </div>
    </div>
    <hr>

    <div id="alert-container" class="alert alert-warning d-none" role="alert">
        Silakan memilih periode terlebih dahulu.
    </div>

    <div class="row">
        <div class="col-md-3" style="margin-left:10px;">
            <div class="form-group">
                <label for="periode" class="form-label" style="font-weight: bold;">Pilih Periode</label>
                <select name="periode" id="periode" class="form-control" onchange="toggleInput()" class="bg-success">
                    <option value="" disabled {{ session('periode') ? '' : 'selected' }}>Pilih Periode</option>
                    @foreach ($periodes as $periode)
                        <option value="{{ $periode->periode }}" {{ session('periode') === $periode->periode ? 'selected' : '' }}>{{ $periode->periode }}</option>
                    @endforeach
                    <option value="other">Lainnya</option>
                </select>
                <input type="text" id="new_periode" class="form-control mt-2" placeholder="Masukkan Periode Baru"
                    style="display: none;" onblur="savePeriode()">
            </div>
        </div>
        <!-- Card 1 -->
        <div class="col-md-3"  style="margin-left:455px;">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h4 class="card-title">Total Pengguna</h4>
                    <p class="card-text">Pengguna Terdaftar {{ $totalPengguna }}</p>
                </div>
            </div>
        </div>
        <!-- Card 2 -->
        {{-- <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h4 class="card-title">Total File</h4>
                    <p class="card-text">File Terbaca</p>
                </div>
            </div>
        </div> --}}
    </div>

    <div class="container mt-3 mb-3">
        <div class="row g-3">
            <div class="col-md-4">
                <a href="#" class="text-decoration-none" onclick="checkPeriode(event, '{{ route('identitas_pengusul.index') }}')">
                    <div class="menu-item">
                        <i class="fas fa-users"></i>
                        <h5 style="color: black !important;">Identitas Pengusul</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#" class="text-decoration-none" onclick="checkPeriode(event, '{{ route('identitas_tim_penyusun.index') }}')">
                    <div class="menu-item">
                        <i class="fas fa-file-alt"></i>
                        <h5 style="color: black !important;">Identitas Tim Penyusun LED</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#" class="text-decoration-none" onclick="checkPeriode(event, '{{ route('kataPengantar.index') }}')">
                    <div class="menu-item">
                        <i class="fas fa-pen"></i>
                        <h5 style="color: black !important;">Kata Pengantar</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#" class="text-decoration-none" onclick="checkPeriode(event, '{{ route('ringkasanEksekutif.index') }}')">
                    <div class="menu-item">
                        <i class="fas fa-clipboard"></i>
                        <h5 style="color: black !important;">Ringkasan Eksekutif</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#" class="text-decoration-none" onclick="checkPeriode(event, '{{ route('pendahuluan.index') }}')">
                    <div class="menu-item">
                        <i class="fas fa-lightbulb"></i>
                        <h5 style="color: black !important;">Pendahuluan</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#" class="text-decoration-none" onclick="checkPeriode(event, '{{ route('laporan_evaluasi_diri') }}')">
                    <div class="menu-item">
                        <i class="fas fa-book"></i>
                        <h5 style="color: black !important;">Laporan Evaluasi Diri</h5>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <script>
        function checkPeriode(event, route) {
            var periode = document.getElementById('periode').value;
            if (periode === '') {
                event.preventDefault();
                document.getElementById('alert-container').classList.remove('d-none');
                return false;
            } else {
                window.location.href = route;
            }
        }

        function toggleInput() {
            var select = document.getElementById('periode');
            var input = document.getElementById('new_periode');
            if (select.value === 'other') {
                input.style.display = 'block';
                input.focus();
            } else {
                savePeriode();
                input.style.display = 'none';
                document.getElementById('alert-container').classList.add('d-none');
            }
        }

        function savePeriode() {
            var select = document.getElementById('periode');
            var periode = select.value === 'other' ? document.getElementById('new_periode').value : select.value;


            if (periode.trim() === '') {
                alert('Silakan masukkan periode yang valid.');
                return;
            }

            console.log("periode" + periode);
            fetch('/save-periode', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        periode: periode
                    })
                });
        }
    </script>
@endsection

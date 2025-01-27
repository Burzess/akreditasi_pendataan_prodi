@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex align-items-center">
        <img src="{{ asset("Asset/Img/logo_itats.png") }}" alt="Logo" style="width: 140px; height: auto; margin-right: 0px;">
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
    <div class="row">
        <!-- Card 1 -->
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h4 class="card-title">Total Pengguna</h4>
                    <p class="card-text">Pengguna Terdaftar {{ $totalPengguna }}</p>
                </div>
            </div>
        </div>
        <!-- Card 2 -->
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h4 class="card-title">Total File</h4>
                    <p class="card-text">File Terbaca</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row g-3">
          <div class="col-md-4">
            <a  href="{{ route('identitas_pengusul.index')}}" class="text-decoration-none">
              <div class="menu-item">
                <i class="fas fa-users"></i>
                <h5>Identitas Pengusul</h5>
              </div>
            </a>
          </div>
          <div class="col-md-4">
            <a  href="{{ route('idm')}}" class="text-decoration-none">
              <div class="menu-item">
                <i class="fas fa-file-alt"></i>
                <h5>Identitas Tim Penyusun LED</h5>
              </div>
            </a>
          </div>
          <div class="col-md-4">
            <a href="{{route('kataPengantar.index')}}" class="text-decoration-none">
              <div class="menu-item">
                <i class="fas fa-pen"></i>
                <h5>Kata Pengantar</h5>
              </div>
            </a>
          </div>
          <div class="col-md-4">
            <a href="{{route('ringkasanEksekutif.index')}}" class="text-decoration-none">
              <div class="menu-item">
                <i class="fas fa-clipboard"></i>
                <h5>Ringkasan Eksekutif</h5>
              </div>
            </a>
          </div>
          <div class="col-md-4">
            <a href="{{ route('pendahuluan.index')}}" class="text-decoration-none">
              <div class="menu-item">
                <i class="fas fa-lightbulb"></i>
                <h5>Pendahuluan</h5>
              </div>
            </a>
          </div>
          <div class="col-md-4">
            <a href="{{ route('laporan_evaluasi_diri') }}" class="text-decoration-none">
              <div class="menu-item">
                <i class="fas fa-book"></i>
                <h5>Laporan Evaluasi Diri</h5>
              </div>
            </a>
          </div>
        </div>
      </div>      
    <hr>

@endsection

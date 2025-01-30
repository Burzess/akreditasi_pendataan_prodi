@extends('layouts.app')

@section('title', 'Laporan Evaluasi Diri')

@section('content')
<div class="container mt-5">
    <h3 class="mb-3">Laporan Evaluasi Diri</h3>
    <div class="d-flex justify-content-between align-items-center">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Laporan Evaluasi Diri</li>
            </ol>
        </nav>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
    </div>
    <hr>

    <div class="row g-3">
        <div class="col-md-4 d-flex">
            <a href="{{ route('kondisiEksternal.index')}}" class="text-decoration-none w-100">
                <div class="menu-item d-flex flex-column align-items-center justify-content-center text-center shadow-lg p-4"
                     style="min-height: 150px; border: 1px solid #ddd;">
                    <i class="fas fa-users fa-2x mb-2"></i>
                    <h5 style="color: black !important">Kondisi Eksternal</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4 d-flex">
            <a href="{{ route('profil_unit.index')}}" class="text-decoration-none w-100">
                <div class="menu-item d-flex flex-column align-items-center justify-content-center text-center shadow-lg p-4 "
                     style="min-height: 150px; border: 1px solid #ddd;">
                    <i class="fas fa-file-alt fa-2x mb-2"></i>
                    <h5 style="color: black !important">Profil Unit Pengelola Program Studi</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4 d-flex">
            <a href="{{ route('kriteria.show')}}" class="text-decoration-none w-100">
                <div class="menu-item d-flex flex-column align-items-center justify-content-center text-center shadow-lg p-4 "
                     style="min-height: 150px; border: 1px solid #ddd;">
                    <i class="fas fa-pen fa-2x mb-2"></i>
                    <h5 style="color: black !important">Kriteria</h5>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection

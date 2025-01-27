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
            <div class="col-md-4">
                <a href="{{ route('kondisiEksternal.index')}}" class="text-decoration-none">
                    <div class="menu-item">
                        <i class="fas fa-users"></i>
                        <h5>Kondisi Eksternal</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('profil_unit.index')}}" class="text-decoration-none">
                    <div class="menu-item">
                        <i class="fas fa-file-alt"></i>
                        <h5>Profil Unit Pengelola Program Studi</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('kriteria.c1.index')}}" class="text-decoration-none">
                    <div class="menu-item">
                        <i class="fas fa-pen"></i>
                        <h5>Kriteria</h5>
                    </div>
                </a>
            </div>
        </div>
    </div>
@endsection

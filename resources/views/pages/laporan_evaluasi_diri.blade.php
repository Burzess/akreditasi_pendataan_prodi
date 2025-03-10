@extends('layouts.app')

@section('title', 'Laporan Evaluasi Diri')

@section('content')
    <header class="mb-4">
        <h1 class="text-3xl font-bold text-yellow-400 mb-2">Laporan Evaluasi Diri</h1>
        <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Laporan Evaluasi Diri']]" />
    </header>

    <div class="flex justify-end mb-4">
        <a href="{{ route('dashboard') }}"
            class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700 transition-colors">
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
        <a href="{{ route('kondisiEksternal.index') }}" class="menu-item">
            <i class="fas fa-users fa-2x text-xl text-blue-500 hover:text-white"></i>
            <h5 class="font-bold text-black">Kondisi Eksternal</h5>
        </a>
        <a href="{{ route('profil_unit.index') }}" class="menu-item">
            <i class="fas fa-file-alt fa-2x text-xl text-blue-500 hover:text-white"></i>
            <h5 class="font-bold text-black">Profil Unit Pengelola Program Studi</h5>
        </a>
        <a href="{{ route('kriteria.show') }}" class="menu-item">
            <i class="fas fa-pen fa-2x text-xl text-blue-500 hover:text-white"></i>
            <h5 class="font-bold text-black">Kriteria</h5>
        </a>
        <a href="{{ route('suplemen_program_studi.index') }}" class="menu-item">
            <i class="fas fa-book fa-2x text-xl text-blue-500 hover:text-white"></i>
            <h5 class="font-bold text-black">Suplemen Program Studi</h5>
        </a>
        <a href="{{ route('analisis_penetapan_program.index') }}" class="menu-item">
            <i class="fas fa-chart-line fa-2x text-xl text-blue-500 hover:text-white"></i>
            <h5 class="font-bold text-black">Analisis dan Penetapan Program PUPPS</h5>
        </a>
    </div>
@endsection

@section('styles')
    <style>
        .menu-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            background-color: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s, color 0.3s, transform 0.2s;
        }

        .menu-item:hover {
            background-color: #f8b501;
            color: white;
            transform: scale(1.05);
        }

        .menu-item i {
            font-size: 30px;
            margin-bottom: 10px;
            transition: color 0.3s;
        }

        .menu-item:hover i {
            color: white;
        }
    </style>
@endsection

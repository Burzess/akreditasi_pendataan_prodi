@extends('layouts.app')

@section('title', 'kriteria')

@section('content')
    <x-nav-kriteria :allKriterias="$allKriterias" kriteriaId="{{ $kriteria->id }}" />

    {{-- Header --}}
    <header class="mb-4 mt-2">
        <h1 class="text-3xl font-bold text-yellow-400 mb-2">Kriteria - C.{{ $kriteria->id . ' ' . $kriteria->nama_kriteria }}
        </h1>
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Laporan Evaluasi Diri', 'url' => route('laporan_evaluasi_diri')],
            ['label' => 'Kriteria C' . $kriteria->id],
        ]" />
    </header>

    <div class="flex justify-end mb-4">
        <a href="{{ route('laporan_evaluasi_diri') }}"
            class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700 transition-colors">
            Kembali
        </a>
    </div>

    <div class="container mx-auto mt-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Card 1: Penetapan -->
            <a href="{{ route('penetapan.index', $kriteria->id) }}" class="text-decoration-none group">
                <div
                    class="block max-w-sm p-6 bg-gray-600 rounded-lg shadow-md text-white text-center transition-transform duration-300 ease-in-out hover:scale-105">
                    <h5 class="mb-2 text-xl font-bold">Penetapan</h5>
                    <p class="text-sm">Deskripsi singkat Penetapan</p>
                </div>
            </a>

            <!-- Card 2: Pelaksanaan -->
            <a href="{{ route('pelaksanaan.index', $kriteria->id) }}" class="text-decoration-none group">
                <div
                    class="block max-w-sm p-6 bg-red-600 rounded-lg shadow-md text-white text-center transition-transform duration-300 ease-in-out hover:scale-105">
                    <h5 class="mb-2 text-xl font-bold">Pelaksanaan</h5>
                    <p class="text-sm">Deskripsi singkat tentang Pelaksanaan</p>
                </div>
            </a>

            <!-- Card 3: Evaluasi -->
            <a href="{{ route('evaluasi.index', $kriteria->id) }}" class="text-decoration-none group">
                <div
                    class="block max-w-sm p-6 bg-yellow-400 rounded-lg shadow-md text-white text-center transition-transform duration-300 ease-in-out hover:scale-105">
                    <h5 class="mb-2 text-xl font-bold">Evaluasi</h5>
                    <p class="text-sm">Deskripsi singkat tentang Evaluasi</p>
                </div>
            </a>

            <!-- Card 4: Pengendalian -->
            <a href="{{ route('pengendalian.index', $kriteria->id) }}" class="text-decoration-none group">
                <div
                    class="block max-w-sm p-6 bg-blue-600 rounded-lg shadow-md text-white text-center transition-transform duration-300 ease-in-out hover:scale-105">
                    <h5 class="mb-2 text-xl font-bold">Pengendalian</h5>
                    <p class="text-sm">Deskripsi singkat tentang Pengendalian</p>
                </div>
            </a>

            <!-- Card 5: Peningkatan -->
            <a href="{{ route('peningkatan.index', $kriteria->id) }}" class="text-decoration-none group">
                <div
                    class="block max-w-sm p-6 bg-green-600 rounded-lg shadow-md text-white text-center transition-transform duration-300 ease-in-out hover:scale-105">
                    <h5 class="mb-2 text-xl font-bold">Peningkatan</h5>
                    <p class="text-sm">Deskripsi singkat tentang Peningkatan</p>
                </div>
            </a>
        </div>
    </div>
@endsection

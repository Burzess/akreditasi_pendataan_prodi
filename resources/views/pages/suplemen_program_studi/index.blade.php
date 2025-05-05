@extends('layouts.app')

@section('title', 'Kriteria')

@section('content')
    {{-- Header --}}
    <header class="mb-6">
        <h1 class="text-3xl font-bold text-teal-600 mb-3">Suplemen Program Studi</h1>
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Laporan Evaluasi Diri', 'url' => route('laporan_evaluasi_diri')],
            ['label' => 'Suplemen Program Studi'],
        ]" />
    </header>

    <div class="flex justify-end mb-4">
        <a href="{{ route('laporan_evaluasi_diri') }}"
            class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700 transition-colors">
            Kembali
        </a>
    </div>

    @if ($suplemenProgramStudis)
        <div class="mb-6">
            <div class="bg-indigo-600 text-white p-4 rounded-t-lg">
                <h2 class="text-lg font-bold">Dokumen Suplemen Program Studi</h2>
            </div>
            <div class="bg-white p-5 shadow-lg rounded-b-lg">
                <table class="w-full bg-gray-50">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="p-3">Nama Dokumen</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-300 text-center">
                            <td class="p-3">MBKM</td>
                            <td class="p-3 flex space-x-3 justify-center">
                                <a href="{{ route('private.file', $suplemenProgramStudis->dokumen_MBKM) }}" target="_blank"
                                    class="text-white px-4 py-2 rounded-md bg-sky-500 hover:bg-sky-600 transition-all">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                                <a href="{{ route('suplemen_program_studi.edit', ['id' => $suplemenProgramStudis->id]) }}"
                                    class="text-white px-4 py-2 rounded-md bg-amber-400 hover:bg-amber-500 transition-all">
                                    <i class="fas fa-edit"></i> Perbarui
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            <div class="bg-blue-700 text-white p-4 rounded-t-lg">
                <h2 class="text-lg font-bold">Detail Mata Kuliah</h2>
            </div>
            <div class="bg-white p-5 shadow-lg overflow-x-auto rounded-b-lg">
                <table class="min-w-full bg-gray-50">
                    <thead class="bg-gray-300">
                        <tr>
                            <th class="p-3">Semester</th>
                            <th class="p-3">Nama Mata Kuliah</th>
                            <th class="p-3">Teori</th>
                            <th class="p-3">Praktikum</th>
                            <th class="p-3">SKS</th>
                            <th class="p-3">Keterangan</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($suplemenProgramStudis->mataKuliahs as $mk)
                            <tr class="border-b odd:bg-white even:bg-gray-100 border-gray-300 text-center">
                                <td class="p-3">{{ $mk->semester }}</td>
                                <td class="p-3 text-left">{{ $mk->nama_mata_kuliah }}</td>
                                <td class="p-3">{{ $mk->teori }}</td>
                                <td class="p-3">{{ $mk->praktikum }}</td>
                                <td class="p-3">{{ $mk->sks }}</td>
                                <td class="p-3">{{ $mk->keterangan }}</td>
                                <td class="p-3">
                                    <a href="{{ route('matakuliah.edit', ['id' => $mk->id]) }}"
                                        class="text-white px-4 py-2 rounded-md bg-amber-400 hover:bg-amber-500 transition-all">
                                        <i class="fas fa-edit"></i> Perbarui
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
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
        @if (session('success'))
            iziToast.success({
                title: 'Berhasil',
                message: '{{ session('success') }}',
                position: 'topRight',
                timeout: 5000
            });
        @endif
    </script>
@endsection

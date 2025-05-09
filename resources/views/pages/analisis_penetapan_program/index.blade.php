@extends('layouts.app')

@section('title', 'kriteria')

@section('content')
    {{-- Header --}}
    <header class="mb-4 mt-2">
        <h1 class="text-3xl font-bold text-yellow-400 mb-2">Analisis dan Penetapan Program PUPPS
        </h1>
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Laporan Evaluasi Diri', 'url' => route('laporan_evaluasi_diri')],
            ['label' => 'Analisis dan Penetapan Program PUPPS'],
        ]" />
    </header>

    <div class="flex justify-end mb-4">
        <a href="{{ route('laporan_evaluasi_diri') }}"
            class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700 transition-colors">
            Kembali
        </a>
    </div>

    @if ($analisisPenetapanProgram)
        <div class="bg-white shadow-md rounded-md overflow-hidden">
            <div class="bg-slate-700 text-white p-4">
                <h2 class="text-lg font-semibold">Dokumen Analisis dan Penetapan Program PUPPS</h2>
            </div>
            <div class="p-6">
                <table class="w-full border border-gray-300 rounded-md overflow-hidden">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="p-4 border border-gray-100">Nama Dokumen</th>
                            <th class="p-4 border border-gray-100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border border-gray-300 bg-gray-50 hover:bg-gray-100 transition">
                            <td class="p-4 text-center">SWOT</td>
                            <td class="p-4 flex space-x-3 justify-center">
                                <a href="{{ route('private.file', ['filename' => $analisisPenetapanProgram->dokumen_SWOT]) }}"
                                    target="_blank"
                                    class="px-4 py-2 text-white bg-blue-700 hover:bg-cyan-800 rounded-md transition">
                                    Preview
                                </a>
                                <a href="{{ route('analisis_penetapan_program.edit', $analisisPenetapanProgram->id) }}"
                                    class="px-4 py-2 text-white bg-yellow-500 hover:bg-yellow-600 rounded-md transition">
                                    Ubah Dokumen
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <script>
            window.location.href = '{{ route('analisis_penetapan_program.create') }}';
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

        @if (session('error'))
            iziToast.error({
                title: 'Gagal',
                message: '{{ session('error') }}',
                position: 'topRight',
                timeout: 5000
            });
        @endif
    </script>
@endsection

@extends('layouts.app')

@section('title', 'Kriteria')

@section('content')
    <x-nav-kriteria :allKriterias="$allKriterias" kriteriaId="{{ $kriteria_id }}" />

    {{-- Header --}}
    <header class="mb-4 mt-2">
        <h1 class="text-3xl font-bold text-yellow-400 mb-2">Pelaksanaan
        </h1>
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Laporan Evaluasi Diri', 'url' => route('laporan_evaluasi_diri')],
            ['label' => 'Kriteria C.' . $kriteria_id, 'url' => route('kriteria.show', ['kriteria_id' => $kriteria_id])],
            ['label' => 'Pelaksanaan'],
        ]" />
    </header>

    <div class="flex justify-end mb-4">
        <a href="{{ route('kriteria.show', ['kriteria_id' => $kriteria_id]) }}"
            class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700 transition-colors">
            Kembali
        </a>
    </div>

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

    <div class="container mt-4">
        @if ($pelaksanaan)
            <!-- Data IKU Section -->
            <div class="mb-6">
                <div class="bg-blue-600 text-white p-4 rounded-t-lg">
                    <h2 class="text-lg font-bold">Data IKU</h2>
                </div>
                <div class="bg-white p-4 overflow-hidden shadow-md">
                    <div class="rounded-lg overflow-x-auto">
                        <table class="min-w-full bg-gray-100">
                            <thead>
                                <tr class="bg-gray-200">
                                    <th class="py-2 px-4 border-l-black text-left">Keterangan</th>
                                    <th class="py-2 px-4 text-left">Target</th>
                                    <th class="py-2 px-4 text-left">Capaian</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($pelaksanaan->iku)
                                    <tr>
                                        <td class="py-2 px-4 text-left">{{ $pelaksanaan->iku->iku->keterangan }}</td>
                                        <td class="py-2 px-4 text-left">{{ $pelaksanaan->iku->iku->target }}</td>
                                        <td class="py-2 px-4 text-left">{{ $pelaksanaan->iku->iku->capaian }}%</td>
                                    </tr>
                                @else
                                    <tr>
                                        <td colspan="3" class="text-left py-2 px-4">Data IKU belum tersedia</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Data IKT Section -->
            <div class="mb-6">
                <div class="bg-green-600 text-white p-4 rounded-t-lg">
                    <h2 class="text-lg font-bold">Data IKT</h2>
                </div>
                <div class="bg-white p-4 overflow-hidden shadow-md rounded-b-lg">
                    <div class="rounded-lg overflow-x-auto">
                        <table class="min-w-full bg-gray-100">
                            <thead>
                                <tr class="bg-gray-200">
                                    <th class="py-2 px-4 border-l-black text-left">Keterangan</th>
                                    <th class="py-2 px-4 text-left">Target</th>
                                    <th class="py-2 px-4 text-left">Capaian</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($pelaksanaan->ikt)
                                    <tr>
                                        <td class="py-2 px-4 text-left">{{ $pelaksanaan->ikt->ikt->keterangan }}</td>
                                        <td class="py-2 px-4 text-left">{{ $pelaksanaan->ikt->ikt->target }}</td>
                                        <td class="py-2 px-4 text-left">{{ $pelaksanaan->ikt->ikt->capaian }}%</td>
                                    </tr>
                                @else
                                    <tr>
                                        <td colspan="3" class="text-left py-2 px-4">Data IKT belum tersedia</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Dokumen Penetapan Section -->
            <div class="mb-6">
                <div class="bg-red-600 text-white p-4 rounded-t-lg">
                    <h2 class="text-lg font-bold">Dokumen Penetapan</h2>
                </div>
                <div class="bg-white p-4 overflow-hidden shadow-md rounded-b-lg">
                    <div class="rounded-lg overflow-x-auto">
                        <table class="min-w-full bg-gray-100">
                            <thead>
                                <tr class="bg-gray-200">
                                    <th class="py-2 px-4 border-l-black text-left">Nama Dokumen</th>
                                    <th class="py-2 px-4 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="py-2 px-4 text-left">SOP</td>
                                    <td class="py-4 px-4 text-left">
                                        <a href="{{ route('private.file', $pelaksanaan->dokumen_SOP) }}" target="_blank"
                                            class="text-white mr-2 px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 transition-colors">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                        <a href="{{ route('pelaksanaan.edit', ['kriteria_id' => $pelaksanaan->kriteria_id, 'pelaksanaan' => $pelaksanaan->id, 'section' => 'SOP']) }}"
                                            class="text-white px-4 py-2 rounded-md bg-yellow-500 hover:bg-yellow-600 transition-colors">
                                            <i class="fas fa-edit"></i> Perbarui
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-4 px-4 text-left">Laporan Pelaksanaan</td>
                                    <td class="py-4 px-4 text-left">
                                        <a href="{{ route('private.file', $pelaksanaan->laporan_pelaksanaan) }}" target="_blank"
                                            class="text-white mr-2 px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 transition-colors">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                        <a href="{{ route('pelaksanaan.edit', ['kriteria_id' => $pelaksanaan->kriteria_id, 'pelaksanaan' => $pelaksanaan->id, 'section' => 'laporan_pelaksanaan']) }}"
                                            class="text-white px-4 py-2 rounded-md bg-yellow-500 hover:bg-yellow-600 transition-colors">
                                            <i class="fas fa-edit"></i> Perbarui
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @else
            <script>
                window.location.href = '{{ route('pelaksanaan.create', ['kriteria_id' => $kriteria_id]) }}';
            </script>
        @endif
    </div>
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
@extends('layouts.app')

@section('title', 'Kriteria')

@section('content')
    <x-nav-kriteria :allKriterias="$allKriterias" kriteriaId="{{ $kriteria_id }}" />

    {{-- Header --}}
    <header class="mb-4 mt-2">
        <h1 class="text-3xl font-bold text-yellow-400 mb-2">Peningkatan
        </h1>
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Laporan Evaluasi Diri', 'url' => route('laporan_evaluasi_diri')],
            ['label' => 'Kriteria C.' . $kriteria_id, 'url' => route('kriteria.show', ['kriteria_id' => $kriteria_id])],
            ['label' => 'Peningkatan'],
        ]" />
    </header>

    <div class="flex justify-end mb-4">
        <a href="{{ route('kriteria.show', ['kriteria_id' => $kriteria_id]) }}"
            class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700 transition-colors">
            Kembali
        </a>
    </div>

    @if (session('success'))
        <x-alert color="green" type="success" message="{{ session('success') }}" />
    @endif

    @if (session('error'))
        <x-alert color="red" type="error" message="{{ session('error') }}" />
    @endif

    <div class="container mt-4">
        @if ($peningkatan)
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
                                @if ($iku)
                                    <tr>
                                        <td class="py-2 px-4 text-left">{{ $iku->keterangan }}</td>
                                        <td class="py-2 px-4 text-left">{{ $iku->target }}</td>
                                        <td class="py-2 px-4 text-left">{{ $iku->capaian }}%</td>
                                    </tr>
                                @else
                                    <tr>
                                        <td colspan="3" class="text-center py-2 px-4">Data IKU belum tersedia</td>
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
                                @if ($ikt)
                                    <tr>
                                        <td class="py-2 px-4 text-left">{{ $ikt->keterangan }}</td>
                                        <td class="py-2 px-4 text-left">{{ $ikt->target }}</td>
                                        <td class="py-2 px-4 text-left">{{ $ikt->capaian }}%</td>
                                    </tr>
                                @else
                                    <tr>
                                        <td colspan="3" class="text-center py-2 px-4">Data IKT belum tersedia</td>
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
                                    <td class="py-2 px-4 text-left">Laporan Rapat Tindak Lanjut</td>
                                    <td class="py-4 px-4 text-left">
                                        <a href="{{ route('private.file', $peningkatan->laporan_rapat_tindak_lanjut) }}"
                                            target="_blank"
                                            class="text-white mr-2 px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 transition-colors">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                        <a href="{{ route('peningkatan.edit', ['kriteria_id' => $peningkatan->kriteria_id, 'peningkatan' => $peningkatan->id, 'section' => 'laporan_rapat_tindak_lanjut']) }}"
                                            class="text-white px-4 py-2 rounded-md bg-yellow-500 hover:bg-yellow-600 transition-colors">
                                            <i class="fas fa-edit"></i> Perbarui
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-4 px-4 text-left">RENOP</td>
                                    <td class="py-4 px-4 text-left">
                                        <a href="{{ route('private.file', $peningkatan->RENOP) }}" target="_blank"
                                            class="text-white mr-2 px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 transition-colors">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                        <a href="{{ route('peningkatan.edit', ['kriteria_id' => $peningkatan->kriteria_id, 'peningkatan' => $peningkatan->id, 'section' => 'RENOP']) }}"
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
                window.location.href = '{{ route('peningkatan.create', ['kriteria_id' => $kriteria_id]) }}';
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

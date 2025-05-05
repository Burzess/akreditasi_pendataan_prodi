@extends('layouts.app')

@section('title', 'Kriteria')

@section('content')
    <x-nav-kriteria :allKriterias="$allKriterias" kriteriaId="{{ $kriteria_id }}" />

    {{-- Header --}}
    <header class="mb-4 mt-2">
        <h1 class="text-3xl font-bold text-yellow-400 mb-2">Penetapan
        </h1>
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Laporan Evaluasi Diri', 'url' => route('laporan_evaluasi_diri')],
            ['label' => 'Kriteria C.' . $kriteria_id, 'url' => route('kriteria.show', ['kriteria_id' => $kriteria_id])],
            ['label' => 'Penetapan'],
        ]" />
    </header>

    <div class="flex justify-end mb-4">
        <a href="{{ route('dashboard') }}"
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
        @if ($penetapan)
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
                                @if ($penetapan->iku)
                                    <tr>
                                        <td class="py-2 px-4 text-left">{{ $penetapan->iku->keterangan }}</td>
                                        <td class="py-2 px-4 text-left">{{ $penetapan->iku->target }}</td>
                                        <td class="py-2 px-4 text-left">{{ $penetapan->iku->capaian }}%</td>
                                    </tr>
                                @else
                                    <tr>
                                        <td colspan="3" class="text-left py-2 px-4">Data IKU belum tersedia</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="flex justify-end mt-3">
                        <a href="{{ route('penetapan.edit', ['kriteria_id' => $penetapan->kriteria_id, 'penetapan' => $penetapan->id, 'section' => 'iku']) }}"
                            class="text-white px-4 py-2 rounded-md text-sm bg-blue-600 hover:bg-blue-700 transition-colors">
                            Edit IKU
                        </a>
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
                                @if ($penetapan->ikt)
                                    <tr>
                                        <td class="py-2 px-4 text-left">{{ $penetapan->ikt->keterangan }}</td>
                                        <td class="py-2 px-4 text-left">{{ $penetapan->ikt->target }}</td>
                                        <td class="py-2 px-4 text-left">{{ $penetapan->ikt->capaian }}%</td>
                                    </tr>
                                @else
                                    <tr>
                                        <td colspan="3" class="text-left py-2 px-4">Data IKT belum tersedia</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="flex justify-end mt-3">
                        <a href="{{ route('penetapan.edit', ['kriteria_id' => $penetapan->kriteria_id, 'penetapan' => $penetapan->id, 'section' => 'ikt']) }}"
                            class="text-white px-4 py-2 rounded-md text-sm bg-green-600 hover:bg-green-700 transition-colors">
                            Edit IKT
                        </a>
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
                                    <td class="py-2 px-4 text-left">RENTRA</td>
                                    <td class="py-4 px-4 text-left">
                                        <a href="{{ route('private.file', $penetapan->RENTRA) }}" target="_blank"
                                            class="text-white mr-2 px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 transition-colors">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                        <a href="{{ route('penetapan.edit', ['kriteria_id' => $penetapan->kriteria_id, 'penetapan' => $penetapan->id, 'section' => 'RENTRA']) }}"
                                            class="text-white px-4 py-2 rounded-md bg-yellow-500 hover:bg-yellow-600 transition-colors">
                                            <i class="fas fa-edit"></i> Perbarui
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-4 px-4 text-left">RENOP</td>
                                    <td class="py-4 px-4 text-left">
                                        <a href="{{ route('private.file', $penetapan->RENOP) }}" target="_blank"
                                            class="text-white mr-2 px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 transition-colors">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                        <a href="{{ route('penetapan.edit', ['kriteria_id' => $penetapan->kriteria_id, 'penetapan' => $penetapan->id, 'section' => 'RENOP']) }}"
                                            class="text-white px-4 py-2 rounded-md bg-yellow-500 hover:bg-yellow-600 transition-colors">
                                            <i class="fas fa-edit"></i> Perbarui
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-4 px-4 text-left">SK Rektor/SK Dekan</td>
                                    <td class="py-4 px-4 text-left">
                                        <a href="{{ route('private.file', $penetapan->SK) }}" target="_blank"
                                            class="text-white mr-2 px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 transition-colors">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                        <a href="{{ route('penetapan.edit', ['kriteria_id' => $penetapan->kriteria_id, 'penetapan' => $penetapan->id, 'section' => 'SK']) }}"
                                            class="text-white px-4 py-2 rounded-md bg-yellow-500 hover:bg-yellow-600 transition-colors">
                                            <i class="fas fa-edit"></i> Perbarui
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-4 px-4 text-left">Standar Mutu</td>
                                    <td class="py-4 px-4 text-left">
                                        <a href="{{ route('private.file', $penetapan->standar_mutu) }}" target="_blank"
                                            class="text-white mr-2 px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 transition-colors">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                        <a href="{{ route('penetapan.edit', ['kriteria_id' => $penetapan->kriteria_id, 'penetapan' => $penetapan->id, 'section' => 'standar_mutu']) }}"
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
                window.location.href = '{{ route('penetapan.create', ['kriteria_id' => $kriteria_id]) }}';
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

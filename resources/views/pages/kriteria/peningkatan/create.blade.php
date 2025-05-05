@extends('layouts.app')

@section('title', 'Kriteria')

@section('content')
    <x-nav-kriteria :allKriterias="$allKriterias" kriteriaId="{{ $kriteria_id }}" />

    {{-- Header --}}
    <header class="mb-4 mt-2">
        <h1 class="text-3xl font-bold text-yellow-400 mb-2">Peningkatan</h1>
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Laporan Evaluasi Diri', 'url' => route('laporan_evaluasi_diri')],
            ['label' => 'Kriteria C.' . $kriteria_id, 'url' => route('kriteria.show', ['kriteria_id' => $kriteria_id])],
            ['label' => 'Peningkatan', 'url' => route('peningkatan.index', ['kriteria_id' => $kriteria_id])],
            ['label' => 'Upload'],
        ]" />
    </header>

    <div class="flex justify-end mb-4">
        <a href="{{ route('kriteria.show', ['kriteria_id' => $kriteria_id]) }}"
            class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700 transition-colors">
            Kembali
        </a>
    </div>

    {{-- Loading Overlay --}}
    <x-loading-overlay id="loading-overlay" />
    {{-- End Loading Overlay --}}

    <div class="container mx-auto mt-4">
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

        <div class="mb-6">
            <div class="bg-blue-700 text-white p-4 rounded-t-lg">
                <h2 class="text-lg font-bold">Upload Dokumen</h2>
            </div>
            <div class="bg-white p-4 overflow-hidden shadow-md rounded-b-lg">
                <div class="rounded-lg overflow-x-auto">
                    <form onsubmit="disableButton(this)" action="{{ route('peningkatan.store', $kriteria_id) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="space-y-4 mb-6">
                            @foreach (['laporan_rapat_tindak_lanjut', 'RENOP'] as $file)
                                <div>
                                    <label for="{{ $file }}"
                                        class="block font-medium">{{ strtoupper(str_replace('_', ' ', $file)) }}</label>
                                    <input type="file" id="{{ $file }}" name="{{ $file }}" required
                                        accept=".doc, .docx, .pdf"
                                        class="@error($file) border-red-500 file:border-red-500 @enderror block w-full text-sm text-gray-500 border rounded-lg file:mr-4 file:py-2 file:px-6 file:border-0 file:text-sm file:font-semibold file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-100 {{ !$errors->has($file) ? 'border-gray-400' : '' }}">
                                    @error($file)
                                        <div class="text-red-500 text-sm mt-1">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            @endforeach
                        </div>

                        <div class="flex justify-end mt-3">
                            <button type="submit" id="submit-button"
                                class="text-white px-4 py-2 rounded-md text-sm bg-blue-600 hover:bg-blue-700 transition-colors">
                                <i class="fa fa-upload" aria-hidden="true"></i> Upload
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function disableButton(form) {
            const button = form.querySelector('#submit-button');
            button.disabled = true;
            button.innerText = 'Menyimpan...';
            button.style.cursor = 'not-allowed';

            document.getElementById('loading-overlay').classList.remove('hidden');
        }
    </script>
@endsection

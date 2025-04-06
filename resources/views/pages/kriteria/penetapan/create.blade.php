@extends('layouts.app')

@section('title', 'Kriteria')

@section('content')
    <x-nav-kriteria :allKriterias="$allKriterias" kriteriaId="{{ $kriteria_id }}" />

    {{-- Header --}}
    <header class="mb-4 mt-2">
        <h1 class="text-3xl font-bold text-yellow-400 mb-2">Penetapan</h1>
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Laporan Evaluasi Diri', 'url' => route('laporan_evaluasi_diri')],
            ['label' => 'Kriteria C.' . $kriteria_id, 'url' => route('kriteria.show', ['kriteria_id' => $kriteria_id])],
            ['label' => 'Penetapan', 'url' => route('penetapan.index', ['kriteria_id' => $kriteria_id])],
            ['label' => 'Buat'],
        ]" />
    </header>

    {{-- Loading Overlay --}}
    <x-loading-overlay id="loading-overlay" />
    {{-- End Loading Overlay --}}

    <div class="container mx-auto mt-4">
        @if (session()->has('error'))
            <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <form onsubmit="disableButton(this)" action="{{ route('penetapan.store', $kriteria_id) }}" method="POST"
            enctype="multipart/form-data" class="bg-white border border-gray-300 rounded-lg shadow-md p-6">
            @csrf

            <!-- IKU -->
            <h2 class="text-lg font-semibold text-white bg-green-600 p-3 rounded-t-md">IKU</h2>
            <div class="space-y-4 mb-6">
                <div>
                    <label for="keterangan_iku" class="block font-medium">Keterangan</label>
                    <textarea id="keterangan_iku" name="keterangan_iku" rows="3"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring focus:ring-green-300"
                        placeholder="Masukkan keterangan..."></textarea>
                </div>
                <div>
                    <label for="target_iku" class="block font-medium">Target</label>
                    <input type="text" id="target_iku" name="target_iku"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring focus:ring-green-300"
                        placeholder="Masukkan target...">
                </div>
                <div>
                    <label for="capaian_iku" class="block font-medium">Capaian (%)</label>
                    <input type="number" id="capaian_iku" name="capaian_iku" min="0" max="100"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring focus:ring-green-300"
                        placeholder="Masukkan capaian dalam persen">
                </div>
            </div>

            <!-- IKT -->
            <h2 class="text-lg font-semibold text-white bg-blue-600 p-3 rounded-t-md">IKT</h2>
            <div class="space-y-4 mb-6">
                <div>
                    <label for="keterangan_ikt" class="block font-medium">Keterangan</label>
                    <textarea id="keterangan_ikt" name="keterangan_ikt" rows="3"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring focus:ring-blue-300"
                        placeholder="Masukkan keterangan..."></textarea>
                </div>
                <div>
                    <label for="target_ikt" class="block font-medium">Target</label>
                    <input type="text" id="target_ikt" name="target_ikt"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring focus:ring-blue-300"
                        placeholder="Masukkan target...">
                </div>
                <div>
                    <label for="capaian_ikt" class="block font-medium">Capaian (%)</label>
                    <input type="number" id="capaian_ikt" name="capaian_ikt" min="0" max="100"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring focus:ring-blue-300"
                        placeholder="Masukkan capaian dalam persen">
                </div>
            </div>

            <!-- Upload Dokumen -->
            <h2 class="text-lg font-semibold text-white bg-red-600 p-3 rounded-t-md">Upload Dokumen</h2>
            <div class="space-y-4 mb-6">
                @foreach (['RENTRA', 'RENOP', 'SK', 'standar_mutu'] as $file)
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

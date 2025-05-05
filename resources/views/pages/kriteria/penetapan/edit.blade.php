@extends('layouts.app')

@section('title', 'Edit Penetapan')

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
            ['label' => 'Perbarui'],
        ]" />
    </header>

    {{-- Loading Overlay --}}
    <x-loading-overlay id="loading-overlay" />
    {{-- End Loading Overlay --}}

    <div class="mt-4">
        @if (session()->has('error'))
            <div class="bg-red-500 text-white p-3 rounded-md">
                {{ session('error') }}
            </div>
        @endif

        @php
            $section = request('section') ?? 'iku';
        @endphp

        <form action="{{ route('penetapan.update', [$kriteria_id, $penetapan->id]) }}" method="POST"
            enctype="multipart/form-data" class="space-y-4" onsubmit="disableButton(this)">
            @csrf
            @method('PUT')

            <input type="hidden" name="section" value="{{ $section }}">

            @if ($section == 'iku')
                <div class="bg-white shadow-md rounded-lg overflow-hidden">
                    <div class="bg-green-600 text-white p-4">
                        <h2 class="text-lg font-bold">IKU</h2>
                    </div>
                    <div class="p-4">
                        <label class="block text-gray-700 font-semibold">Keterangan</label>
                        <textarea name="keterangan_iku" class="w-full p-2 border rounded-md">{{ $penetapan->iku->keterangan ?? '' }}</textarea>

                        <label class="block text-gray-700 font-semibold mt-2">Target</label>
                        <input type="text" class="w-full p-2 border rounded-md" name="target_iku"
                            value="{{ $penetapan->iku->target ?? '' }}">

                        <label class="block text-gray-700 font-semibold mt-2">Capaian (%)</label>
                        <input type="number" class="w-full p-2 border rounded-md" name="capaian_iku"
                            value="{{ $penetapan->iku->capaian ?? '' }}" min="0" max="100">
                    </div>
                </div>
            @endif

            @if ($section == 'ikt')
                <div class="bg-white shadow-md rounded-lg overflow-hidden">
                    <div class="bg-blue-600 text-white p-4">
                        <h2 class="text-lg font-bold">IKT</h2>
                    </div>
                    <div class="p-4">
                        <label class="block text-gray-700 font-semibold">Keterangan</label>
                        <textarea name="keterangan_ikt" class="w-full p-2 border rounded-md">{{ $penetapan->ikt->keterangan ?? '' }}</textarea>

                        <label class="block text-gray-700 font-semibold mt-2">Target</label>
                        <input type="text" class="w-full p-2 border rounded-md" name="target_ikt"
                            value="{{ $penetapan->ikt->target ?? '' }}">

                        <label class="block text-gray-700 font-semibold mt-2">Capaian (%)</label>
                        <input type="number" class="w-full p-2 border rounded-md" name="capaian_ikt"
                            value="{{ $penetapan->ikt->capaian ?? '' }}" min="0" max="100">
                    </div>
                </div>
            @endif

            @if (in_array($section, ['RENTRA', 'RENOP', 'SK', 'standar_mutu']))
                <div class="bg-white shadow-md rounded-lg overflow-hidden">
                    <div class="bg-red-600 text-white p-4">
                        <h2 class="text-lg font-bold">Upload Dokumen</h2>
                    </div>
                    <div class="p-4">
                        <label class="block text-gray-700 font-semibold">
                            @if ($section == 'RENTRA')
                                RENTRA
                            @elseif ($section == 'RENOP')
                                RENOP
                            @elseif ($section == 'SK')
                                SK
                            @elseif ($section == 'standar_mutu')
                                Standar Mutu
                            @endif
                        </label>
                        <input type="file" name="{{ $section }}" required accept=".pdf, .doc, .docx"
                            class="@error($section) border-red-500 file:border-red-500 @enderror block w-full text-sm text-gray-500 border rounded-lg file:mr-4 file:py-2 file:px-6 file:border-0 file:text-sm file:font-semibold file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-100 {{ !$errors->has($section) ? 'border-gray-400' : '' }}">
                    </div>
                </div>
            @endif

            <div class="flex justify-end space-x-2">
                @if ($section == 'ikt' || $section == 'iku')
                    <button type="submit" id="submit-button"
                        class="text-white px-4 py-2 rounded-md text-sm bg-blue-600 hover:bg-blue-700 transition-colors">
                        <i class="fa fa-pencil" aria-hidden="true"></i> Perbarui
                    </button>
                @else
                    <button type="submit" id="submit-button"
                        class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                        <i class="fas fa-upload"></i> Upload
                    </button>
                @endif
                <a href="{{ route('penetapan.index', $kriteria_id) }}"
                    class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
                    Batal
                </a>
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

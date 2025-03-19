@extends('layouts.app')

@section('title', 'Edit Penetapan')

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
            ['label' => 'Perbarui'],
        ]" />
    </header>

    <div class="mt-4">
        @if (session()->has('error'))
            <div class="bg-red-500 text-white p-3 rounded-md">
                {{ session('error') }}
            </div>
        @endif

        @php
            $section = request('section') ?? 'iku';
        @endphp

        <form action="{{ route('peningkatan.update', [$kriteria_id, $peningkatan->id]) }}" method="POST"
            enctype="multipart/form-data" class="space-y-4" onsubmit="disableButton(this)">
            @csrf
            @method('PUT')

            <input type="hidden" name="section" value="{{ $section }}">

            @if (in_array($section, ['laporan_rapat_tindak_lanjut', 'RENOP']))
                <div class="bg-white shadow-md rounded-lg overflow-hidden">
                    <div class="bg-red-600 text-white p-4">
                        <h2 class="text-lg font-bold">Upload Dokumen</h2>
                    </div>
                    <div class="p-4">
                        <label class="block mb-1 text-gray-700 font-semibold">
                            @if ($section == 'laporan_rapat_tindak_lanjut')
                                Laporan Rapatt Tindak Lanjut
                            @elseif ($section == 'RENOP')
                                RENOP
                            @endif
                        </label>
                        <input type="file" name="{{ $section }}" required accept=".pdf, .doc, .docx"
                            class="@error($section) border-red-500 file:border-red-500 @enderror block w-full text-sm text-gray-500 border rounded-lg file:mr-4 file:py-2 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-100 {{ !$errors->has($section) ? 'border-gray-400' : '' }}">
                        @error($section)
                            <div class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
            @endif

            <div class="flex justify-end space-x-2">
                <button type="submit" id="submit-button"
                    class="text-white px-4 py-2 rounded-md text-sm bg-blue-600 hover:bg-blue-700 transition-colors">
                    <i class="fa fa-upload" aria-hidden="true"></i> Upload
                </button>
                <a href="{{ route('peningkatan.index', $kriteria_id) }}"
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
        }
    </script>
@endsection

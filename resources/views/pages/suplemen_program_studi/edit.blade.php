@extends('layouts.app')

@section('title', 'Kriteria')

@section('content')
    {{-- Header --}}
    <header class="mb-4 mt-2">
        <h1 class="text-3xl font-bold text-yellow-400 mb-2">
            Suplemen Program Studi
        </h1>
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Laporan Evaluasi Diri', 'url' => route('laporan_evaluasi_diri')],
            ['label' => 'Suplemen Program Studi', 'url' => route('suplemen_program_studi.index')],
            ['label' => 'Perbarui'],
        ]" />
    </header>

    {{-- Loading Overlay --}}
    <x-loading-overlay id="loading-overlay" />
    {{-- End Loading Overlay --}}

    <div class="mt-4">
        <form action="{{ route('suplemen_program_studi.update', $suplemenProgramStudi->id) }}" method="POST"
            enctype="multipart/form-data" class="space-y-4" onsubmit="disableButton(this)">
            @csrf
            @method('PUT')

            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="bg-indigo-600 text-white p-4">
                    <h2 class="text-lg font-bold">Perbarui Dokumen</h2>
                </div>
                <div class="p-4">
                    <label class="block mb-1 text-gray-700 font-semibold">
                        Dokumen MBKM
                    </label>
                    <input type="file" name="dokumen_MBKM" required accept=".pdf, .doc, .docx"
                        class="@error('dokumen_MBKM') border-red-500 file:border-red-500 @enderror {{ !$errors->has('dokumen_MBKM') ? 'border-gray-400' : '' }} block w-full text-sm text-gray-500 border rounded-lg file:mr-4 file:py-2 file:px-6 file:border-0 file:text-sm file:font-semibold file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-100">
                    @error('dokumen_MBKM')
                        <div class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="p-4 pt-1 flex justify-end space-x-2">
                    <button type="submit" id="submit-button"
                        class="text-white px-4 py-2 rounded-md text-sm bg-indigo-600 hover:bg-indigo-700 transition-colors">
                        <i class="fa fa-upload" aria-hidden="true"></i> Upload
                    </button>
                    <a href="{{ route('suplemen_program_studi.index') }}"
                        class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
                        Batal
                    </a>
                </div>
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

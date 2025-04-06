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

    {{-- Loading Overlay --}}
    <x-loading-overlay id="loading-overlay" />
    {{-- End Loading Overlay --}}

    <div class="container mt-4">
        <div class="mb-6 shadow-lg">
            <div class="bg-blue-700 text-white p-4 rounded-t-lg">
                <h2 class="text-lg font-bold">Upload Dokumen</h2>
            </div>
            <div class="p-6">
                <form
                    action="{{ isset($analisisPenetapanProgram) ? route('analisis_penetapan_program.update', ['id' => $analisisPenetapanProgram->id]) : route('analisis_penetapan_program.store') }}"
                    method="POST" enctype="multipart/form-data" class="space-y-4" onsubmit="disableButton(this)">
                    @csrf
                    @if (isset($analisisPenetapanProgram))
                        @method('PUT')
                    @endif

                    <div>
                        <label for="dokumen_SWOT" class="block font-semibold mb-2">Dokumen SWOT</label>
                        <input type="file" id="dokumen_SWOT" name="dokumen_SWOT" required accept=".pdf, .doc, .docx"
                        class="@error('dokumen_SWOT') border-red-500 file:border-red-500 @enderror {{ !$errors->has('dokumen_SWOT') ? 'border-gray-400' : '' }} block w-full text-sm text-gray-500 border rounded-lg file:mr-4 file:py-2 file:px-6 file:border-0 file:text-sm file:font-semibold file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-300 ">
                        <p class="text-sm text-red-500 mt-1">Format: .pdf, .doc, .docx</p>
                        @error('dokumen_SWOT')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                        @if (isset($analisisPenetapanProgram))
                            <p class="mt-2 text-blue-600 underline">
                                <a href="{{ route('private.file', ['filename' => $analisisPenetapanProgram->dokumen_SWOT]) }}"
                                    target="_blank">Lihat Dokumen</a>
                            </p>
                        @endif
                    </div>

                    <div class="flex justify-end space-x-2">
                        @if (isset($analisisPenetapanProgram))
                            <a href="{{ route('analisis_penetapan_program.index') }}"
                                class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">Batal</a>
                        @endif
                        <button type="submit" id="submit-button"
                            class="text-white px-4 py-2 rounded-md text-sm bg-blue-600 hover:bg-blue-700 transition-colors">
                            <i class="fa fa-upload" aria-hidden="true"></i> Upload
                        </button>
                    </div>
                </form>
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

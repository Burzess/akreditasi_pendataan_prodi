@extends('layouts.app')

@section('title', 'kriteria')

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
            ['label' => 'Perbarui Matakuliah'],
        ]" />
    </header>

    {{-- Loading Overlay --}}
    <x-loading-overlay id="loading-overlay" />
    {{-- End Loading Overlay --}}

    <div class="container mt-4">
        <div class="w-full mb-4">
            <div class="bg-white shadow-md rounded-lg">
                <div class="bg-teal-600 text-white p-4 rounded-t-lg">
                    <h2 class="text-lg font-semibold">Update Data</h2>
                </div>
                <div class="p-6">
                    <form action="{{ route('matakuliah.update', ['id' => $matakuliah->id]) }}" method="POST"
                        enctype="multipart/form-data" class="space-y-4" onsubmit="disableButton(this)">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="semester" class="block font-medium">Semester</label>
                                <input type="text"
                                    class="block w-full mt-1 border p-2 rounded focus:ring focus:ring-teal-300 @error('semester') border-red-500 @else border-gray-300 @enderror"
                                    id="semester" name="semester" value="{{ old('semester', $matakuliah->semester) }}">
                                @error('semester')
                                    <div class="text-red-500 text-sm mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div>
                                <label for="nama_mata_kuliah" class="block font-medium">Nama Mata Kuliah</label>
                                <input type="text"
                                    class="block w-full mt-1 border p-2 rounded focus:ring focus:ring-teal-300 @error('nama_mata_kuliah') border-red-500 @else border-gray-300 @enderror"
                                    id="nama_mata_kuliah" name="nama_mata_kuliah"
                                    value="{{ old('nama_mata_kuliah', $matakuliah->nama_mata_kuliah) }}">
                                @error('nama_mata_kuliah')
                                    <div class="text-red-500 text-sm mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div>
                                <label for="teori" class="block font-medium">Teori</label>
                                <input type="text"
                                    class="block w-full mt-1 border p-2 rounded focus:ring focus:ring-teal-300 @error('teori') border-red-500 @else border-gray-300 @enderror"
                                    id="teori" name="teori" value="{{ old('teori', $matakuliah->teori) }}">
                                @error('teori')
                                    <div class="text-red-500 text-sm mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div>
                                <label for="praktikum" class="block font-medium">Praktikum</label>
                                <input type="text"
                                    class="block w-full mt-1 border p-2 rounded focus:ring focus:ring-teal-300 @error('praktikum') border-red-500 @else border-gray-300 @enderror"
                                    id="praktikum" name="praktikum" value="{{ old('praktikum', $matakuliah->praktikum) }}">
                                @error('praktikum')
                                    <div class="text-red-500 text-sm mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div>
                                <label for="sks" class="block font-medium">SKS</label>
                                <input type="text"
                                    class="block w-full mt-1 border p-2 rounded focus:ring focus:ring-teal-300 @error('sks') border-red-500 @else border-gray-300 @enderror"
                                    id="sks" name="sks" value="{{ old('sks', $matakuliah->sks) }}">
                                @error('sks')
                                    <div class="text-red-500 text-sm mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div>
                                <label for="keterangan" class="block font-medium">Keterangan</label>
                                <input type="text"
                                    class="block w-full mt-1 border p-2 rounded focus:ring focus:ring-teal-300 @error('keterangan') border-red-500 @else border-gray-300 @enderror"
                                    id="keterangan" name="keterangan" value="{{ old('keterangan', $matakuliah->keterangan) }}">
                                @error('keterangan')
                                    <div class="text-red-500 text-sm mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="flex justify-end mt-3 gap-2">
                            <button type="submit"
                                class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700">Update</button>
                            <a href="{{ route('suplemen_program_studi.index') }}"
                                class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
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
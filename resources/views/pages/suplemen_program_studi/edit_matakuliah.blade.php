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

    <div class="container mt-4">
        <div class="w-full mb-4">
            <div class="bg-white shadow-md rounded-lg">
                <div class="bg-teal-600 text-white p-4 rounded-t-lg">
                    <h2 class="text-lg font-semibold">Update Data</h2>
                </div>
                <div class="p-6">
                    <form action="{{ route('matakuliah.update', ['id' => $matakuliah->id]) }}" method="POST"
                        enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="semester" class="block font-medium">Semester</label>
                                <input type="text"
                                    class="block w-full mt-1 border border-gray-300 p-2 rounded focus:ring focus:ring-teal-300"
                                    id="semester" name="semester" value="{{ $matakuliah->semester }}">
                            </div>
                            <div>
                                <label for="nama_mata_kuliah" class="block font-medium">Nama Mata Kuliah</label>
                                <input type="text"
                                    class="block w-full mt-1 border border-gray-300 p-2 rounded focus:ring focus:ring-teal-300"
                                    id="nama_mata_kuliah" name="nama_mata_kuliah"
                                    value="{{ $matakuliah->nama_mata_kuliah }}">
                            </div>
                            <div>
                                <label for="teori" class="block font-medium">Teori</label>
                                <input type="text"
                                    class="block w-full mt-1 border border-gray-300 p-2 rounded focus:ring focus:ring-teal-300"
                                    id="teori" name="teori" value="{{ $matakuliah->teori }}">
                            </div>
                            <div>
                                <label for="praktikum" class="block font-medium">Praktikum</label>
                                <input type="text"
                                    class="block w-full mt-1 border border-gray-300 p-2 rounded focus:ring focus:ring-teal-300"
                                    id="praktikum" name="praktikum" value="{{ $matakuliah->praktikum }}">
                            </div>
                            <div>
                                <label for="sks" class="block font-medium">SKS</label>
                                <input type="text"
                                    class="block w-full mt-1 border border-gray-300 p-2 rounded focus:ring focus:ring-teal-300"
                                    id="sks" name="sks" value="{{ $matakuliah->sks }}">
                            </div>
                            <div>
                                <label for="keterangan" class="block font-medium">Keterangan</label>
                                <input type="text"
                                    class="block w-full mt-1 border border-gray-300 p-2 rounded focus:ring focus:ring-teal-300"
                                    id="keterangan" name="keterangan" value="{{ $matakuliah->keterangan }}">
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

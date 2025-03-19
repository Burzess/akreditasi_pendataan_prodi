@extends('layouts.app')

@section('content')
    <!-- Header -->
    <header class="mb-4">
        <h1 class="text-3xl font-bold text-yellow-400 mb-2">
            {{ isset($identitasTimPenyusun) ? 'Edit Tim Penyusun' : 'Tambah Tim Penyusun' }}
        </h1>
        <!-- Breadcrumb -->
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Identitas Tim Penyusun', 'url' => route('identitas_tim_penyusun.index')],
            ['label' => isset($identitasTimPenyusun) ? 'Perbarui' : 'Tambah'],
        ]" />
    </header>

    <div class="flex justify-end mb-4">
        <a href="{{ route('identitas_tim_penyusun.index') }}"
            class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700 transition-colors">
            Kembali
        </a>
    </div>

    <!-- Card -->
    <div class="bg-white shadow-lg rounded-lg p-6">
        <form
            action="{{ isset($identitasTimPenyusun) ? route('identitas_tim_penyusun.update', $identitasTimPenyusun->id) : route('identitas_tim_penyusun.store') }}"
            method="POST" onsubmit="disableButton(this)">
            @csrf
            @if (isset($identitasTimPenyusun))
                @method('PUT')
            @endif

            <div class="flex">
                <!-- Nama Field -->
                <div class="mb-4 flex-1 mr-4">
                    <label for="nama" class="block mb-2 text-sm font-medium text-gray-900">Nama</label>
                    <input type="text" name="nama" id="nama"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        value="{{ isset($identitasTimPenyusun) ? $identitasTimPenyusun->nama : old('nama') }}" required>
                    @error('nama')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- NIP Field -->
                <div class="mb-4 flex-1 ml-4">
                    <label for="NIP" class="block mb-2 text-sm font-medium text-gray-900">NIP</label>
                    <input type="text" name="NIP" id="NIP"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        value="{{ isset($identitasTimPenyusun) ? $identitasTimPenyusun->NIP : old('NIP') }}" required>
                    @error('NIP')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4 flex-1 ml-4">
                    <label for="jabatan" class="block mb-2 text-sm font-medium text-gray-900">Jabatan</label>
                    <input type="text" name="jabatan" id="jabatan"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        value="{{ isset($identitasTimPenyusun) ? $identitasTimPenyusun->jabatan : old('jabatan') }}" required>
                    @error('jabatan')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Jabatan Field -->

            <!-- Action Buttons -->
            <div class="flex justify-end gap-2">
                <button type="submit"  id="submit-button"
                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5">
                    {{ isset($identitasTimPenyusun) ? 'Update' : 'Simpan' }}
                </button>
                <button type="reset"
                    class="text-white bg-yellow-500 hover:bg-yellow-600 focus:ring-4 focus:outline-none focus:ring-yellow-300 font-medium rounded-lg text-sm px-5 py-2.5">
                    Reset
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
        }
    </script>
@endsection
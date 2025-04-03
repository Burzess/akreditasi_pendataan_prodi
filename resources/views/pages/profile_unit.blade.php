@extends('layouts.app')
@section('title', 'Profil Unit Pengelola Program Studi')
@section('content')
    {{-- Header --}}
    <header class="mb-4">
        <h1 class="text-3xl font-bold text-yellow-400 mb-2">Profil Unit Pengelola Program Studi</h1>
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Lapoeran Evaluasi Diri', 'url' => route('laporan_evaluasi_diri')],
            ['label' => 'Profil Unit'],
        ]" />
    </header>

    <!-- Tombol Kembali -->
    <div class="flex justify-between mb-4">
        <div></div>
        <a href="{{ route('laporan_evaluasi_diri') }}"
            class="text-white bg-gray-600 hover:bg-gray-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
            Kembali
        </a>
    </div>

    <!-- Loading Overlay -->
    <div id="loading-overlay"
        class="hidden fixed inset-0 z-50 flex justify-center items-center w-full h-full bg-gray-50/90">
        <div
            class="px-6 py-3 text-lg font-medium leading-none text-center text-gray-800 animate-pulse">
            Menyimpan...
        </div>
    </div>
    <!-- Fields -->
    @php
        $fields = [
            'sejarah' => 'Sejarah Unit Pengelola Program Studi',
            'visi_misi' => 'Visi, Misi, Tujuan, Strategi, dan Tata Nilai',
            'organisasi_tata_kerja' => 'Organisasi dan Tata Kerja',
            'mahasiswa_lulusan' => 'Mahasiswa dan Lulusan',
            'dosen_tenaga' => 'Dosen dan Tenaga Kependidikan',
            'keuangan_sarana' => 'Keuangan dan Sarana',
            'sistem_mutu' => 'Sistem Penjaminan Mutu',
            'kinerja_unit' => 'Kinerja Unit Pengelola Program Studi dan Program Studi yang Diakreditasi',
        ];
    @endphp

    @foreach ($fields as $field => $label)
        <div class="mb-4 bg-white border border-gray-200 rounded-lg shadow-sm">
            <!-- Card Header -->
            <div class="flex items-center justify-between p-4 border-b border-gray-200">
                <h5 class="text-base font-semibold text-gray-900">{{ $label }}</h5>
                <div class="text-sm text-end text-gray-500">
                    @if ($profilUnit && isset($profilUnit->metadata[$field]))
                        <small>Dibuat oleh: {{ $profilUnit->metadata[$field]['created_by'] }} pada
                            {{ \Carbon\Carbon::parse($profilUnit->metadata[$field]['created_at'])->locale('id')->translatedFormat('l, F j, Y') }}</small>
                        @if (isset($profilUnit->metadata[$field]['updated_at']) &&
                                $profilUnit->metadata[$field]['created_at'] != $profilUnit->metadata[$field]['updated_at']
                        )
                            <br>
                            <small>Terakhir diperbarui oleh: {{ $profilUnit->metadata[$field]['updated_by'] }} pada
                                {{ \Carbon\Carbon::parse($profilUnit->metadata[$field]['updated_at'])->locale('id')->translatedFormat('l, F j, Y') }}</small>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Card Body -->
            <div class="p-4">
                <!-- Preview Section -->
                <div id="preview-{{ $field }}">
                    <p class="text-center">{!! $profilUnit?->$field ?? 'Data belum tersedia.' !!}</p>
                    <div class="flex justify-end mt-4">
                        <button onclick="editField('{{ $field }}')"
                            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                            {{ $profilUnit?->$field != null ? 'Ubah' : 'Buat' }}
                        </button>
                    </div>
                </div>

                <!-- Form Section -->
                <div id="container-{{ $field }}" style="display: none;">
                    <form id="form-{{ $field }}" onsubmit="disableButton(this)"
                        action="{{ $profilUnit ? route('profil_unit.update', $profilUnit->id) : route('profil_unit.store') }}"
                        method="POST">
                        @csrf
                        @if ($profilUnit)
                            @method('PUT')
                        @endif
                        <x-tiptap-editor id="{{ $field }}" name="{{ $field }}" :content="$profilUnit?->$field ?? ''" />
                        <div class="flex justify-end gap-2 mt-4">
                            <button type="submit"
                                class="submit-button text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                                Simpan
                            </button>
                            <button type="button" onclick="cancelEdit('{{ $field }}')"
                                class="text-gray-900 bg-white border border-gray-300 focus:ring-4 focus:outline-none focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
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

        function disableButton(form) {
            const button = form.querySelector('.submit-button');
            button.disabled = true;
            button.innerText = 'Menyimpan...';
            button.style.cursor = 'not-allowed';

            document.getElementById('loading-overlay').classList.remove('hidden');
        }

        function editField(field) {
            document.getElementById('preview-' + field).style.display = 'none';
            document.getElementById('container-' + field).style.display = 'block';
        }

        function cancelEdit(field) {
            document.getElementById('container-' + field).style.display = 'none';
            document.getElementById('preview-' + field).style.display = 'block';
        }
    </script>
@endsection

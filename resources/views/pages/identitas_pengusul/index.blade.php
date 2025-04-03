@extends('layouts.app')

@section('title', 'Identitas Pengusul')

@section('content')
    <div class="container mx-auto mt-6 px-4">
        <!-- Header -->
        <header class="mb-4">
            <h1 class="text-3xl font-bold text-yellow-400 mb-2">Identitas Pengusul</h1>
            <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Identitas Pengusul']]" />
        </header>

        <div class="flex justify-end mb-4">
            <a href="{{ route('dashboard') }}"
                class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700 transition-colors">
                Kembali
            </a>
        </div>

        <div id="loading-overlay"
            class="hidden fixed inset-0 z-50 flex justify-center items-center w-full h-full bg-gray-50/90">
            <div
                class="px-6 py-3 text-lg font-medium leading-none text-center text-gray-800 animate-pulse">
                Menyimpan...
            </div>
        </div>

        <!-- Form Identitas Pengusul -->
        <form method="POST"
            action="{{ $identitasPengusul ? route('identitas_pengusul.update', $identitasPengusul) : route('identitas_pengusul.store') }}"
            class="bg-white shadow-md rounded-lg p-6" onsubmit="disableButton(this)">
            @csrf
            @method($identitasPengusul ? 'PUT' : 'POST')

            <div class="overflow-x-auto">
                <table class="w-full border border-gray-300">
                    <tbody>
                        @php
                            $fields = [
                                'perguruan_tinggi' => 'Perguruan Tinggi',
                                'unit_pengelola_program_studi' => 'Unit Pengelola Program Studi',
                                'jenis_program' => 'Jenis Program',
                                'nama_program_studi' => 'Nama Program Studi',
                                'alamat' => 'Alamat',
                                'nomor_telpon' => 'Nomor Telepon',
                                'email' => 'E-mail',
                                'website' => 'Website',
                                'nomor_SK_pendirian_PT' => 'Nomor SK Pendirian PT',
                                'tanggal_SK_pendirian_PT' => 'Tanggal SK Pendirian PT',
                                'pejabat_penandatangan' => 'Pejabat Penandatangan',
                                'nomor_SK_pembukaan_PS' => 'Nomor SK Pembukaan PS',
                                'tanggal_SK_pembukaan_PS' => 'Tanggal SK Pembukaan PS',
                                'pejabat_penandatangan_PS' => 'Pejabat Penandatangan PS',
                                'tahun_pertama_kali_menerima_mahasiswa' => 'Tahun Pertama Kali Menerima Mahasiswa',
                                'peringkat_terbaru' => 'Peringkat Terbaru',
                                'akreditasi_PS' => 'Akreditasi PS',
                                'nomor_SK_BAN_PT' => 'Nomor SK BAN-PT',
                            ];
                        @endphp
                        @foreach ($fields as $key => $label)
                            <tr class="border-b border-gray-300">
                                <th class="py-3 px-4 bg-gray-100 font-semibold text-gray-700 text-left w-1/3">
                                    {{ $label }}</th>
                                <td class="py-3 px-4">
                                    @if ($key == 'alamat')
                                        <textarea name="{{ $key }}"
                                            class="w-full border @error($key) border-red-500 @else border-gray-300 @enderror rounded-lg p-2 focus:ring focus:ring-blue-200">{{ $identitasPengusul->$key ?? '' }}</textarea>
                                    @elseif ($key == 'email')
                                        <input type="email" name="{{ $key }}"
                                            value="{{ $identitasPengusul->$key ?? '' }}"
                                            class="w-full border @error($key) border-red-500 @else border-gray-300 @enderror rounded-lg p-2 focus:ring focus:ring-blue-200">
                                    @elseif ($key == 'website')
                                        <input type="url" name="{{ $key }}"
                                            value="{{ $identitasPengusul->$key ?? '' }}"
                                            class="w-full border @error($key) border-red-500 @else border-gray-300 @enderror rounded-lg p-2 focus:ring focus:ring-blue-200">
                                    @elseif (str_contains($key, 'tanggal'))
                                        <input type="date" name="{{ $key }}"
                                            value="{{ $identitasPengusul->$key ?? '' }}"
                                            class="w-full border @error($key) border-red-500 @else border-gray-300 @enderror rounded-lg p-2 focus:ring focus:ring-blue-200">
                                    @else
                                        <input type="text" name="{{ $key }}"
                                            value="{{ $identitasPengusul->$key ?? '' }}"
                                            class="w-full border @error($key) border-red-500 @else border-gray-300 @enderror rounded-lg p-2 focus:ring focus:ring-blue-200">
                                    @endif
                                    @error($key)
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Tombol Simpan -->
                <div class="flex justify-end mt-6">
                    <button type="submit" id="submit-button"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                        Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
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
            const button = form.querySelector('#submit-button');
            button.disabled = true;
            button.innerText = 'Menyimpan...';
            button.style.cursor = 'not-allowed';

            document.getElementById('loading-overlay').classList.remove('hidden');
        }
    </script>
@endsection

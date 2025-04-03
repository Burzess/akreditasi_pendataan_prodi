@extends('layouts.app')

@section('title', 'Daftar Pendahuluan')

@section('content')
    <div class="container mt-5">
        <header class="mb-4">
            <h1 class="text-3xl font-bold text-yellow-500 mb-2">Pendahuluan</h1>
            <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Pendahuluan']]" />
        </header>

        <div class="flex justify-end mb-4">
            <a href="{{ route('dashboard') }}"
                class="text-white px-4 py-2 rounded-md text-sm bg-gray-600 hover:bg-gray-700 transition-colors">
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

        <div class="p-6 mx-auto bg-white border border-gray-200 rounded-lg shadow-md max-w-screen mt-4">
            <h3 class="mb-3 text-2xl font-semibold text-center text-gray-800">Pendahuluan</h3>
            <div class="space-y-5 text-gray-700">
                <div>
                    <h4 class="font-semibold text-lg">Dasar Penyusunan</h4>
                    <div class="bg-gray-50 p-3 rounded-md">{!! $pendahuluan->dasar_penyusunan ?? 'Belum ada data.' !!}</div>
                </div>
                <div>
                    <h4 class="font-semibold text-lg">Tim Penyusun dan Tanggung Jawabnya</h4>
                    <div class="bg-gray-50 p-3 rounded-md">{!! $pendahuluan->tim_penyusun_dan_tanggung_jawabnya ?? 'Belum ada data.' !!}</div>
                </div>
                <div>
                    <h4 class="font-semibold text-lg">Mekanisme Kerja</h4>
                    <div class="bg-gray-50 p-3 rounded-md">{!! $pendahuluan->mekanisme_kerja ?? 'Belum ada data.' !!}</div>
                </div>
            </div>

            <!-- Tombol Create/Update -->
            <hr class="my-4">
            <div class="flex justify-between mt-4">
                @if ($pendahuluan)
                    <p class="font-semibold text-sm text-gray-600/80">
                        Dibuat oleh: {{ $pendahuluan->createdBy->name ?? 'Tidak diketahui' }} pada
                        {{ \Carbon\Carbon::parse($pendahuluan->created_at)->locale('id')->translatedFormat('l, F j, Y') }}
                        @if ($pendahuluan->created_at != $pendahuluan->updated_at)
                        <br> Diperbarui oleh: {{ $pendahuluan->createdBy->name ?? 'Tidak diketahui' }} pada
                        {{ \Carbon\Carbon::parse($pendahuluan->updated_at)->locale('id')->translatedFormat('l, F j, Y') }}
                        @endif
                    </p>
                @endif
                <button data-modal-target="prefaceModal" data-modal-toggle="prefaceModal"
                    class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-2.5 text-center">
                    {{ $pendahuluan ? 'Perbarui Pendahuluan' : 'Buat Pendahuluan' }}
                </button>
            </div>
        </div>

        <!-- Modal untuk Create/Update Pendahuluan -->
        <div id="prefaceModal" tabindex="-1" aria-hidden="true"
            class=" bg-black/20 hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-3xl max-h-full">
                <!-- Modal content -->
                <div class="relative bg-white rounded-lg shadow">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                        <h3 class="text-xl font-semibold text-gray-900">
                            {{ $pendahuluan ? 'Perbarui Pendahuluan' : 'Buat Pendahuluan' }}
                        </h3>
                        <button type="button"
                            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                            data-modal-hide="prefaceModal">
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <div class="p-4 md:p-5">
                        <form id="form-editor" onsubmit="disableButton(this)"
                            action="{{ $pendahuluan ? route('pendahuluan.update', $pendahuluan->id) : route('pendahuluan.store') }}"
                            method="post">
                            @csrf
                            @if ($pendahuluan)
                                @method('PUT')
                            @endif
                            <div class="space-y-4">
                                <div>
                                    <label class="font-semibold text-lg">Dasar Penyusunan</label>
                                    <x-tiptap-editor id="dasarPenyusunan" name="dasar_penyusunan" :content="$pendahuluan->dasar_penyusunan ?? ''"
                                        class="text-lg" />
                                </div>
                                <div>
                                    <label class="font-semibold text-lg">Tim Penyusun dan Tanggung Jawabnya</label>
                                    <x-tiptap-editor id="timPenyusunDanTanggungJawabnya" name="tim_penyusun_dan_tanggung_jawabnya"
                                        :content="$pendahuluan->tim_penyusun_dan_tanggung_jawabnya ?? ''" />
                                </div>
                                <div>
                                    <label class="font-semibold text-lg">Mekanisme Kerja</label>
                                    <x-tiptap-editor id="mekanismeKerja" name="mekanisme_kerja" :content="$pendahuluan->mekanisme_kerja ?? ''" />
                                </div>
                            </div>
                            <!-- Modal footer -->
                            <div class="flex justify-end items-center space-x-2 mt-4">
                                <button type="button" data-modal-hide="prefaceModal"
                                    class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10">
                                    Tutup
                                </button>
                                <button type="submit"
                                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                                    {{ $pendahuluan ? 'Perbarui' : 'Buat' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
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

        @if (session('error'))
            iziToast.error({
                title: 'Gagal',
                message: '{{ session('error') }}',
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

@extends('layouts.app')
@section('title', 'Kondisi Eksternal')
@section('content')
    <div class="container mt-3">
        {{-- Header --}}
        <header class="mb-4">
            <h1 class="text-3xl font-bold text-yellow-400 mb-2">Kondisi Eksternal</h1>
            <x-breadcrumb :items="[
                ['label' => 'Dashboard', 'url' => route('dashboard')],
                ['label' => 'Laporan Evaluasi Diri', 'url' => route('laporan_evaluasi_diri')],
                ['label' => 'Kondisi Eksternal'],
            ]" />
        </header>

        <div class="flex justify-end mb-4">
            <a href="{{ route('laporan_evaluasi_diri') }}"
                class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700 transition-colors">
                Kembali
            </a>
        </div>

        <!-- Container Kondisi Eksternal -->
        <div class="p-6 mx-auto bg-white border border-gray-200 rounded-lg shadow-md max-w-screen mt-4">
            <h3 class="mb-3 text-2xl font-semibold text-center text-gray-800">Kondisi Eksternal</h3>
            <!-- Konten Kondisi Eksternal -->
            <div id="preface-content"
                class="p-3 mx-auto bg-gray-50 rounded-md text-gray-700 text-break overflow-auto max-w-full">
                {!! $kondisiEksternal->content ?? 'Belum ada kondisi eksternal yang tersedia.' !!}
            </div>
            <!-- Tombol Create/Update -->
            <hr class="my-4">
            <div class="flex justify-between mt-4">
                @if ($kondisiEksternal)
                    <p class="font-semibold text-sm text-gray-600/80">
                        Dibuat oleh: {{ $kondisiEksternal->createdBy->name ?? 'Tidak diketahui' }} pada
                        {{ \Carbon\Carbon::parse($kondisiEksternal->created_at)->locale('id')->translatedFormat('l, F j, Y') }}
                        @if ($kondisiEksternal->created_at != $kondisiEksternal->updated_at)
                            <br> Diperbarui oleh: {{ $kondisiEksternal->createdBy->name ?? 'Tidak diketahui' }} pada
                            {{ \Carbon\Carbon::parse($kondisiEksternal->updated_at)->locale('id')->translatedFormat('l, F j, Y') }}
                        @endif
                    </p>
                    <button data-modal-target="prefaceModal" data-modal-toggle="prefaceModal"
                        class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Perbarui Kondisi Eksternal
                    </button>
                @else
                    <div class="flex justify-end">
                        <button data-modal-target="prefaceModal" data-modal-toggle="prefaceModal"
                            class="text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                            Buat Kondisi Eksternal
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <!-- Modal untuk Create/Update Kondisi Eksternal -->
        <div id="prefaceModal" tabindex="-1" aria-hidden="true"
            class=" bg-black/20 backdrop-blur-sm hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-3xl max-h-full">
                <!-- Modal content -->
                <div class="relative bg-white rounded-lg shadow">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                        <h3 class="text-xl font-semibold text-gray-900">
                            {{ $kondisiEksternal ? 'Perbarui Kondisi Eksternal' : 'Buat Kondisi Eksternal' }}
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
                        <form id="form-kondisiEksternal" onsubmit="disableButton(this)"
                            action="{{ $kondisiEksternal ? route('kondisiEksternal.update', $kondisiEksternal->id) : route('kondisiEksternal.store') }}"
                            method="post">
                            @csrf
                            @if ($kondisiEksternal)
                                @method('PUT')
                            @endif

                            <x-tiptap-editor id="kondisiEksternal" :content="$kondisiEksternal->content ?? ''" />

                            <!-- Modal footer -->
                            <div class="flex justify-end items-center space-x-2 mt-4">
                                <button type="button" data-modal-hide="prefaceModal"
                                    class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10">
                                    Tutup
                                </button>
                                <button type="submit" id="submit-button"
                                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                                    {{ $kondisiEksternal ? 'Perbarui' : 'Buat' }}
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
        }
    </script>
@endsection

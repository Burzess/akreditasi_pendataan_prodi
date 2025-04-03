@extends('layouts.app')

@section('title', 'Kata Pengantar')

@section('content')
    <div class="container mt-3">
        {{-- Header --}}
        <header class="mb-4">
            <h1 class="text-3xl font-bold text-yellow-400 mb-2">Kata Pengantar</h1>
            <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Kata Pengantar']]" />
        </header>

        <div class="flex justify-end mb-4">
            <a href="{{ route('dashboard') }}"
                class="text-white px-4 py-2 rounded-md text-sm bg-gray-600 hover:bg-gray-700 transition-colors">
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

        <!-- Container Kata Pengantar -->
        <div class="p-4 mx-auto bg-white border border-gray-200 rounded-lg shadow-md max-w-screen mt-4">
            <h3 class="mb-3 text-2xl font-semibold text-center text-gray-800">Kata Pengantar</h3>
            <!-- Konten Kata Pengantar -->
            <div id="preface-content" class="p-3 mx-auto bg-gray-50 rounded-md text-gray-700 text-break overflow-auto max-w-full">
                {!! $kataPengantar->content ?? 'Belum ada kata pengantar yang tersedia.' !!}
            </div>
            <!-- Tombol Create/Update -->
            <hr class="my-4">
            <div class="flex justify-between mt-4">
                @if ($kataPengantar)
                    <p class="font-semibold text-sm text-gray-600/80">
                        Dibuat oleh: {{ $kataPengantar->createdBy->name ?? 'Tidak diketahui' }} pada
                        {{ \Carbon\Carbon::parse($kataPengantar->created_at)->locale('id')->translatedFormat('l, F j, Y') }}
                        @if ($kataPengantar->created_at != $kataPengantar->updated_at)
                            <br> Diperbarui oleh: {{ $kataPengantar->createdBy->name ?? 'Tidak diketahui' }} pada
                            {{ \Carbon\Carbon::parse($kataPengantar->updated_at)->locale('id')->translatedFormat('l, F j, Y') }}
                        @endif
                    </p>
                    <button data-modal-target="prefaceModal" data-modal-toggle="prefaceModal"
                        class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Perbarui Kata Pengantar
                    </button>
                @else
                    <button data-modal-target="prefaceModal" data-modal-toggle="prefaceModal"
                        class="text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Buat Kata Pengantar
                    </button>
                @endif
            </div>
        </div>

        <!-- Modal untuk Create/Update Kata Pengantar -->
        <div id="prefaceModal" tabindex="-1" aria-hidden="true"
            class=" bg-black/20 hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-3xl max-h-full">
                <!-- Modal content -->
                <div class="relative bg-white rounded-lg shadow">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                        <h3 class="text-xl font-semibold text-gray-900">
                            {{ $kataPengantar ? 'Perbarui Kata Pengantar' : 'Buat Kata Pengantar' }}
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
                        <form id="form-kataPengantar" onsubmit="disableButton(this)"
                            action="{{ $kataPengantar ? route('kataPengantar.update', $kataPengantar->id) : route('kataPengantar.store') }}"
                            method="post">
                            @csrf
                            @if ($kataPengantar)
                                @method('PUT')
                            @endif

                            <x-tiptap-editor id="kataPengantar" :content="$kataPengantar->content ?? ''" />

                            <!-- Modal footer -->
                            <div class="flex justify-end items-center space-x-2 mt-4">
                                <button type="button" data-modal-hide="prefaceModal"
                                    class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10">
                                    Tutup
                                </button>
                                <button type="submit" id="submit-button"
                                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                                    {{ $kataPengantar ? 'Perbarui' : 'Buat' }}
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

        function disableButton(form) {
            const button = form.querySelector('#submit-button');
            button.disabled = true;
            button.innerText = 'Menyimpan...';
            button.style.cursor = 'not-allowed';

            document.getElementById('loading-overlay').classList.remove('hidden');
        }
    </script>
@endsection

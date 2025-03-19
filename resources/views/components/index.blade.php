@extends('layouts.app')

@section('title', 'Identitas Tim Penyusun')

@section('content')
    <!-- Header -->
    <header class="mb-6">
        <h1 class="text-3xl mb-2 font-bold text-yellow-400">Tim Penyusun</h1>
        <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Identitas Tim Penyusun']]" />
    </header>

    <div id="alert">
        @if (session('success'))
            <x-alert color="green" type="success" message="{{ session('success') }}" />
        @endif
    </div>

    <!-- Actions -->
    <div class="flex justify-between items-center mb-4">
        <a href="{{ route('identitas_tim_penyusun.create') }}"
            class="bg-green-600 text-white px-4 py-2 rounded-md text-sm hover:bg-green-700">
            Tambah Anggota
        </a>
        <a href="{{ route('dashboard') }}"
            class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700 transition-colors">
            Kembali
        </a>
    </div>

    {{-- Table --}}
    <x-table 
        :columns="['No', 'Nama', 'NIP', 'JABATAN', 'Aksi']" 
        :columns_db="['nama', 'NIP', 'jabatan']" :data="$identitasTimPenyusuns" 
        :editRoute="route('identitas_tim_penyusun.edit', ':id')"
        :actions="true"
        :search="true"
    />

    <!-- Modal -->
    <div id="popup-modal" tabindex="-1" aria-hidden="true"
        class=" fixed inset-0 items-center justify-center bg-gray-800 bg-opacity-50 hidden">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow">
                <button type="button"
                    class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                    onclick="closeDeleteModal()">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
                <div class="p-4 md:p-5 text-center">
                    <svg class="mx-auto mb-4 text-gray-800 w-12 h-12" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <h3 class="mb-5 text-lg font-normal text-gray-500">
                        Apakah Anda yakin ingin menghapus anggota ini?
                    </h3>
                    <button id="confirm-delete"
                        class="text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg text-sm px-5 py-2.5">
                        Ya, saya yakin
                    </button>
                    <button onclick="closeDeleteModal()"
                        class="py-2.5 px-5 text-sm font-medium text-gray-900 bg-white rounded-lg border border-gray-200 hover:bg-gray-100">
                        Tidak, batalkan
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        let deleteId = null;

        function showDeleteModal(index) {
            deleteId = filteredData[index].id;
            document.getElementById("popup-modal").classList.remove("hidden");
            document.getElementById("popup-modal").classList.add("flex");
        }

        document.getElementById("confirm-delete").addEventListener("click", function() {
            if (deleteId !== null) {
                this.disabled = true;
                this.innerText = 'Menghapus...';
                this.style.cursor = 'not-allowed';

                fetch(`/identitas_tim_penyusun/${deleteId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        filteredData = filteredData.filter(item => item.id !== deleteId);
                        renderTable();
                        closeDeleteModal();
                        this.disabled = false;
                        this.innerText = 'Ya, saya yakin';
                        this.style.cursor = 'pointer';
                        displaySuccessAlert('Data Berhasil dihapus');
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        this.disabled = false;
                        this.innerText = 'Ya, saya yakin';
                    });
            }
        });

        function closeDeleteModal() {
            document.getElementById("popup-modal").classList.remove("flex");
            document.getElementById("popup-modal").classList.add("hidden");
            deleteId = null;
        }

        function displaySuccessAlert(message) {
            const alertContainer = document.getElementById('alert');
            if (!alertContainer) return;

            alertContainer.innerHTML = `
                <div id="alert-success"
                    class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-100" role="alert"
                    data-auto-dismiss="5000">
                    <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                    </svg>
                    <div class="ms-3 text-sm font-medium">
                        ${message}
                    </div>
                    <button type="button"
                        class="ms-auto -mx-1.5 -my-1.5 hover:text-green-400 text-green-600 rounded-lg focus:ring-2 p-1.5 inline-flex items-center justify-center h-8 w-8"
                        onclick="this.parentElement.remove()" aria-label="Close">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                    </button>
                </div>
            `;
            setTimeout(() => {
                document.getElementById('alert-success').remove();
            }, 5000);
        }
    </script>
@endsection

@extends('layouts.app')

@section('title', 'Identitas Tim Penyusun')

@section('content')
    <!-- Header -->
    <header class="mb-6">
        <h1 class="text-2xl md:text-3xl mb-2 font-bold text-yellow-400">Identitas Tim Penyusun</h1>
        <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Identitas Tim Penyusun']]" />
    </header>

    <!-- Actions -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-4 gap-3">
        <button onclick="openCreateModal()"
            class="w-full md:w-auto bg-green-600 text-white px-3 md:px-4 py-2 rounded-md text-sm text-center hover:bg-green-700">
            Tambah Anggota
        </button>
        <a href="{{ route('dashboard') }}"
            class="w-full md:w-auto bg-gray-600 text-white px-3 md:px-4 py-2 rounded-md text-sm text-center hover:bg-gray-700 transition-colors">
            Kembali
        </a>
    </div>

    <div id="loading-overlay" class="hidden fixed inset-0 z-50 flex justify-center items-center w-full h-full bg-gray-50/90">
        <div class="px-6 py-3 text-lg font-medium leading-none text-center text-gray-800 animate-pulse">
            Menyimpan...
        </div>
    </div>

    <div class="bg-white rounded-sm shadow p-4">
        <table id="data-table" class="min-w-full max-w-full">
            <thead>
                <tr>
                    <th
                        class="px-4 py-3 md:px-5 md:py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs md:text-sm font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap min-w-[50px]">
                        #
                        </>
                    <th
                        class="px-4 py-3 md:px-5 md:py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs md:text-sm font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap min-w-[200px]">
                        Nama
                    </th>
                    <th
                        class="px-4 py-3 md:px-5 md:py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs md:text-sm font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap min-w-[150px]">
                        NIP
                    </th>
                    <th
                        class="px-4 py-3 md:px-5 md:py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs md:text-sm font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap min-w-[180px]">
                        Jabatan
                    </th>
                    <th
                        class="px-4 py-3 md:px-5 md:py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs md:text-sm font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap min-w-[200px]">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($identitasTimPenyusuns as $user)
                    <tr>
                        <td
                            class="px-4 py-2 md:px-5 md:py-5 border-b border-gray-200 {{ $loop->iteration % 2 == 0 ? 'bg-gray-100' : 'bg-white' }} text-sm">
                            {{ $loop->iteration }}
                        </td>
                        <td
                            class="px-4 py-2 md:px-5 md:py-5 border-b border-gray-200 {{ $loop->iteration % 2 == 0 ? 'bg-gray-100' : 'bg-white' }} text-sm">
                            {{ $user->nama }}
                        </td>
                        <td
                            class="px-4 py-2 md:px-5 md:py-5 border-b border-gray-200 {{ $loop->iteration % 2 == 0 ? 'bg-gray-100' : 'bg-white' }} text-sm">
                            {{ $user->NIP }}
                        </td>
                        <td
                            class="px-4 py-2 md:px-5 md:py-5 border-b border-gray-200 {{ $loop->iteration % 2 == 0 ? 'bg-gray-100' : 'bg-white' }} text-sm">
                            {{ $user->jabatan }}
                        </td>
                        <td
                            class="px-4 py-2 md:px-5 md:py-5 border-b border-gray-200 {{ $loop->iteration % 2 == 0 ? 'bg-gray-100' : 'bg-white' }} text-sm">
                            <div class="flex flex-col md:flex-row gap-2">
                                <button onclick="openEditModal({{ $user->toJson() }})"
                                    class="w-full md:w-auto bg-blue-500 hover:bg-blue-700 text-white text-xs md:text-sm font-bold py-1.5 px-3 rounded">
                                    Edit
                                </button>
                                <button
                                    onclick="openDeleteModal('{{ $user->nama }}','{{ route('identitas_tim_penyusun.destroy', $user->id) }}')"
                                    class="w-full md:w-auto bg-red-500 hover:bg-red-700 text-white text-xs md:text-sm font-bold py-1.5 px-3 rounded">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-5 md:px-5 md:py-5 text-center text-sm">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal Delete -->
    <form method="POST" id="delete-form" onsubmit="disableButton(this)"
        class="hidden fixed inset-0 bg-gray-900/50 backdrop-blur-sm flex justify-center items-center z-50">
        @csrf
        @method('DELETE')
        <div class="bg-white rounded-lg shadow-lg p-4 md:p-6 w-11/12 md:max-w-sm">
            <div class="text-center">
                <svg class="mx-auto mb-4 text-gray-800 w-10 h-10 md:w-12 md:h-12" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <h3 class="mb-3 md:mb-5 text-base md:text-lg text-gray-600">
                    Apakah Anda yakin ingin menghapus <span id="name-delete" class="font-semibold text-gray-700"></span>?
                </h3>

                <button type="submit"
                    class="submit-button w-full md:w-auto text-xs md:text-sm text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg px-4 py-2 md:px-5 md:py-2.5">
                    Ya, saya yakin
                </button>
                <button type="button" onclick="this.closest('form').classList.add('hidden')"
                    class="mt-2 md:mt-3 w-full md:w-auto text-xs md:text-sm font-medium text-gray-900 bg-white rounded-lg border border-gray-300 hover:bg-gray-100 px-4 py-2 md:px-5 md:py-2.5">
                    Tidak, batalkan
                </button>
            </div>
        </div>
    </form>

    <!-- Modal Tambah Anggota -->
    <div id="user-modal" onsubmit="disableButton(this)"
        class="hidden fixed inset-0 bg-gray-900/50 backdrop-blur-sm flex justify-center items-center z-50">
        <form method="POST" id="user-form" class="bg-white rounded-lg p-4 md:p-6 w-11/12 md:w-1/2 lg:w-1/3">
            @csrf
            <input type="hidden" name="_method" value="POST">

            <h2 id="modal-title" class="text-lg md:text-xl font-bold mb-3 md:mb-4">Tambah Anggota</h2>

            <div class="mb-3 md:mb-4">
                <label class="block text-gray-700 mb-1 text-xs md:text-sm">Nama</label>
                <input type="text" name="nama" id="nama"
                    class="w-full px-2 md:px-3 py-1.5 md:py-2 border rounded-lg text-xs md:text-sm @error('nama') border-red-500 @enderror"
                    value="{{ old('nama') }}">
                @error('nama')
                    <div class="text-red-500 text-xs md:text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 md:mb-4">
                <label class="block text-gray-700 mb-1 text-xs md:text-sm">NIP</label>
                <input type="text" name="NIP" id="NIP"
                    class="w-full px-2 md:px-3 py-1.5 md:py-2 border rounded-lg text-xs md:text-sm @error('NIP') border-red-500 @enderror"
                    value="{{ old('NIP') }}">
                @error('NIP')
                    <div class="text-red-500 text-xs md:text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 md:mb-4">
                <label class="block text-gray-700 mb-1 text-xs md:text-sm">Jabatan</label>
                <input type="text" name="jabatan" id="jabatan"
                    class="w-full px-2 md:px-3 py-1.5 md:py-2 border rounded-lg text-xs md:text-sm @error('jabatan') border-red-500 @enderror"
                    value="{{ old('jabatan') }}">
                @error('jabatan')
                    <div class="text-red-500 text-xs md:text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex flex-col md:flex-row justify-end space-y-2 md:space-y-0 md:space-x-3 mt-4">
                <button type="button" onclick="closeModal()"
                    class="w-full md:w-auto bg-gray-300 hover:bg-gray-400 text-xs md:text-sm text-gray-700 px-3 md:px-4 py-2 rounded-lg">
                    Batal
                </button>
                <button type="submit"
                    class="submit-button w-full md:w-auto bg-green-600 hover:bg-green-700 text-xs md:text-sm text-white px-3 md:px-4 py-2 rounded-lg">
                    Simpan
                </button>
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

        function openDeleteModal(nama, url) {
            const form = document.getElementById('delete-form');
            const name = document.getElementById('name-delete');

            name.innerText = nama;
            form.action = url;
            form.classList.remove('hidden');
        }

        function toggleModal() {
            const modal = document.getElementById('user-modal');
            const form = document.getElementById('user-form');

            modal.classList.toggle('hidden');

            if (modal.classList.contains('hidden')) {
                form.querySelectorAll('.text-red-500').forEach(el => el.remove());

                form.querySelectorAll('input').forEach(input => {
                    input.classList.remove('border-red-500');
                });
            }
        }

        function openCreateModal() {
            const form = document.getElementById('user-form');
            const title = document.getElementById('modal-title');

            form.reset();
            form.action = "{{ route('identitas_tim_penyusun.store') }}";
            form.querySelector('input[name="_method"]').value = 'POST';
            title.textContent = 'Tambah Anggota';

            form.nama.value = '';
            form.NIP.value = '';
            form.jabatan.value = '';

            toggleModal();
        }

        function openEditModal(userData) {
            const form = document.getElementById('user-form');
            const title = document.getElementById('modal-title');

            form.action = `{{ url('identitas_tim_penyusun') }}/${userData.id}`;
            form.querySelector('input[name="_method"]').value = 'PUT';
            title.textContent = 'Edit Anggota';

            form.nama.value = userData.nama;
            form.NIP.value = userData.NIP;
            form.jabatan.value = userData.jabatan;

            toggleModal();
        }

        function closeModal() {
            const modal = document.getElementById('user-modal');
            const form = document.getElementById('user-form');

            form.querySelectorAll('.text-red-500').forEach(el => el.remove());

            form.querySelectorAll('input').forEach(input => {
                input.classList.remove('border-red-500');
            });

            modal.classList.add('hidden');
        }

        // Auto show modal on validation error
        document.addEventListener('DOMContentLoaded', function() {
            @if ($errors->any())
                @if (session('edit_user'))
                    const user = @json(session('edit_user'));
                    openEditModal(user);
                @else
                    openCreateModal();
                @endif
            @endif
        });

        function disableButton(form) {
            const button = form.querySelector('.submit-button');
            button.disabled = true;
            button.innerText = 'Menyimpan...';
            button.style.cursor = 'not-allowed';

            document.getElementById('loading-overlay').classList.remove('hidden');
        }
    </script>
@endsection

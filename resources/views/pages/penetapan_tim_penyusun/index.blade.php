@extends('layouts.app')

@section('title', 'Penetapan Tim Penyusun')

@section('content')
    <x-nav-pelaksanaan />

    <!-- Header -->
    <header class="mb-6">
        <h1 class="text-2xl md:text-3xl mb-2 font-bold text-yellow-400">Penetapan Tim Penyusun</h1>
        <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Penetapan Tim Penyusun']]" />
    </header>

    <!-- Actions -->
    <div class="flex flex-row justify-between items-center mb-4 gap-3">
        <div class="flex items-center gap-2 w-full">
            <button onclick="openCreateModal()"
                class="flex items-center bg-green-600 text-white px-3 py-2 rounded-md text-sm hover:bg-green-700 transition-colors">
                <svg class="w-5 h-5 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12h4m-2 2v-4M4 18v-1a3 3 0 0 1 3-3h4a3 3 0 0 1 3 3v1a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1Zm8-10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                </svg>
                Tambah Anggota
            </button>
        </div>
        <a href="{{ route('dashboard') }}"
            class="bg-gray-600 text-white px-3 py-2 rounded-md text-sm text-center hover:bg-gray-700 transition-colors">
            Kembali
        </a>
    </div>

    {{-- Loading Overlay --}}
    <x-loading-overlay id="loading-overlay" />
    {{-- End Loading Overlay --}}

    <div class="bg-white rounded-sm shadow p-4">
        <table id="data-table" class="min-w-full max-w-full">
            <thead>
                <tr>
                    <th
                        class="px-4 py-3 md:px-5 md:py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs md:text-sm font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap min-w-[50px]">
                        #
                    </th>
                    <th
                        class="px-4 py-3 md:px-5 md:py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs md:text-sm font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap min-w-[200px]">
                        Nama
                    </th>
                    <th
                        class="px-4 py-3 md:px-5 md:py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs md:text-sm font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap min-w-[150px]">
                        Surat Tugas
                    </th>
                    <th
                        class="px-4 py-3 md:px-5 md:py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs md:text-sm font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap min-w-[180px]">
                        Kriteria
                    </th>
                    <th
                        class="px-4 py-3 md:px-5 md:py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs md:text-sm font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap min-w-[200px]">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($timPenyusuns as $user)
                    <tr>
                        <td
                            class="px-4 py-2 md:px-5 md:py-5 border-b border-gray-200 {{ $loop->iteration % 2 == 0 ? 'bg-gray-100' : 'bg-white' }} text-sm">
                            {{ $loop->iteration }}
                        </td>
                        <td
                            class="px-4 py-2 md:px-5 md:py-5 border-b border-gray-200 {{ $loop->iteration % 2 == 0 ? 'bg-gray-100' : 'bg-white' }} text-sm">
                            {{ $user->nama_PIC }}
                        </td>
                        <td
                            class="px-4 py-2 md:px-5 md:py-5 border-b border-gray-200 {{ $loop->iteration % 2 == 0 ? 'bg-gray-100' : 'bg-white' }} text-sm">
                            <a href="{{ route('private.file', $user->surat_tugas) }}" target="_blank" rel="noopener noreferrer"
                                class="underline text-blue-500">Surat Tugas</a>
                        </td>
                        <td
                            class="px-4 py-2 md:px-5 md:py-5 border-b border-gray-200 {{ $loop->iteration % 2 == 0 ? 'bg-gray-100' : 'bg-white' }} text-sm">
                            C.{{ $user->kriteria->id . ' ' . $user->kriteria->nama_kriteria }}
                        </td>
                        <td
                            class="px-4 py-2 md:px-5 md:py-5 border-b border-gray-200 {{ $loop->iteration % 2 == 0 ? 'bg-gray-100' : 'bg-white' }} text-sm">
                            <div class="flex flex-row gap-1">
                                <button onclick="openEditModal({{ $user->toJson() }}, '{{ $user->surat_tugas }}')"
                                    class="w-auto bg-blue-500 hover:bg-blue-700 text-white text-xs font-bold py-1 px-2 rounded-l-sm">
                                    <svg class="w-4 h-5 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="square" stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M7 19H5a1 1 0 0 1-1-1v-1a3 3 0 0 1 3-3h1m4-6a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm7.441 1.559a1.907 1.907 0 0 1 0 2.698l-6.069 6.069L10 19l.674-3.372 6.07-6.07a1.907 1.907 0 0 1 2.697 0Z" />
                                    </svg>
                                </button>
                                <button
                                    onclick="openDeleteModal('{{ $user->nama }}','{{ route('penetapan_tim_penyusun.destroy', $user->id) }}')"
                                    class="w-auto bg-red-500 hover:bg-red-700 text-xs font-bold py-1 px-2 rounded-r-sm">
                                    <svg class="w-4 h-5 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <form method="POST" id="delete-form" onsubmit="disableButton(this)"
        class="hidden fixed inset-0 bg-gray-900/50 backdrop-blur-md flex justify-center items-center z-50">
        @csrf
        @method('DELETE')
        <div class="bg-white rounded-lg shadow-lg p-4 md:p-6 w-11/12 md:max-w-sm">
            <button type="button" class="absolute top-2 right-2 text-gray-500 hover:text-gray-700"
                onclick="this.closest('form').classList.add('hidden')">
                ✕
            </button>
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
                <button type="button"
                    class="mt-2 md:mt-3 w-full md:w-auto text-xs md:text-sm font-medium text-gray-900 bg-white rounded-lg border border-gray-300 hover:bg-gray-100 px-4 py-2 md:px-5 md:py-2.5">
                    Tidak, batalkan
                </button>
            </div>
        </div>
    </form>

    <!-- Universal Modal -->
    <div id="user-modal" class="hidden fixed inset-0 bg-gray-900/50 backdrop-blur-md flex justify-center items-center z-50">
        <form method="POST" enctype="multipart/form-data" id="user-form"
            class="bg-white rounded-lg p-4 md:p-6 w-11/12 md:w-1/2 lg:w-1/3">
            @csrf
            <input type="hidden" name="_method" value="POST">

            <h2 id="modal-title" class="text-lg md:text-xl font-bold mb-3 md:mb-4">Tambah Anggota</h2>

            <div class="mb-3 md:mb-4">
                <label class="block text-gray-700 mb-1 text-xs md:text-sm">Nama PIC</label>
                <input type="text" name="nama_PIC" id="nama_PIC"
                    class="w-full px-2 md:px-3 py-1.5 md:py-2 border rounded-lg text-xs md:text-sm @error('nama_PIC') border-red-500 @enderror"
                    value="{{ old('nama_PIC') }}">
                @error('nama_PIC')
                    <div class="text-red-500 text-xs md:text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 md:mb-4">
                <label class="block text-gray-700 mb-1 text-xs md:text-sm">Upload Surat Tugas</label>
                <input type="file" name="surat_tugas" id="surat_tugas"
                    class="@error('surat_tugas') border-red-500 file:border-red-500 @enderror block w-full  text-sm text-gray-500 border rounded-lg file:mr-4 file:py-2 file:px-6 file:border-0 file:text-sm file:font-semibold file:bg-gray-300 file:text-gray-900 {{ !$errors->has('surat_tugas') ? 'border-gray-800' : '' }}"
                    value="{{ old('surat_tugas') }}">
                @error('surat_tugas')
                    <div class="text-red-500 text-xs md:text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 md:mb-4">
                <label class="block text-gray-700 mb-1 text-xs md:text-sm">Kriteria</label>
                <select name="kriteria_id" id="kriteria_id"
                    class="w-full px-2 md:px-3 py-1.5 md:py-2 border rounded-lg text-xs md:text-sm block @error('kriteria_id') border-red-500 @enderror">
                    <option value="" disabled selected>Pilih Kriteria</option>
                    @foreach ($allKriterias as $index => $kriteria)
                        <option value="{{ $kriteria->id }}" {{ old('kriteria_id') == $kriteria->id ? 'selected' : '' }}>
                            C{{ $index + 1 }}. {{ $kriteria->nama_kriteria }}</option>
                    @endforeach
                </select>
                @error('kriteria_id')
                    <div class="text-red-500 text-xs md:text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex flex-col md:flex-row justify-end space-y-2 md:space-y-0 md:space-x-3 mt-4">
                <button type="button" onclick="closeModal()"
                    class="submit-button w-full md:w-auto bg-gray-300 hover:bg-gray-400 text-xs md:text-sm text-gray-700 px-3 md:px-4 py-2 rounded-lg">
                    Batal
                </button>
                <button type="submit"
                    class="w-full md:w-auto bg-green-600 hover:bg-green-700 text-xs md:text-sm text-white px-3 md:px-4 py-2 rounded-lg">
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
            document.getElementById('file-preview')?.remove();

            form.reset();
            form.action = "{{ route('penetapan_tim_penyusun.store') }}";
            form.querySelector('input[name="_method"]').value = 'POST';
            title.textContent = 'Tambah Anggota';

            form.nama_PIC.value = '';
            form.kriteria_id.value = '';

            toggleModal();
        }

        function openEditModal(userData, filePath) {
            const form = document.getElementById('user-form');
            const title = document.getElementById('modal-title');
            const fileInput = document.getElementById('surat_tugas');

            form.action = `{{ url('penetapan_tim_penyusun') }}/${userData.id}`;
            form.querySelector('input[name="_method"]').value = 'PUT';
            title.textContent = 'Edit Anggota';

            console.log(userData);
            form.nama_PIC.value = userData.nama_PIC;
            form.kriteria_id.value = userData.kriteria_id;

            const oldFilePreview = document.getElementById('file-preview');
            if (oldFilePreview) {
                oldFilePreview.remove();
            }

            const filePreview = document.createElement('div');
            filePreview.id = 'file-preview';
            filePreview.className = 'mt-2 text-xs text-gray-500';
            filePreview.innerHTML = `
                    File saat ini: 
                    <a href="/file/${filePath}" target="_blank" rel="noopener noreferrer" class="underline text-blue-500">
                        Surat Tugas
                    </a>
                `;
            fileInput.parentNode.appendChild(filePreview);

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
        }
    </script>
@endsection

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
            ['label' => 'Upload'],
        ]" />
    </header>

    {{-- Loading Overlay --}}
    <x-loading-overlay id="loading-overlay" />
    {{-- End Loading Overlay --}}

    <div class="container mt-4">
        <div class="mb-6 shadow-lg">
            <div class="bg-blue-700 text-white p-4 rounded-t-lg">
                <h2 class="text-lg font-bold">Upload Dokumen</h2>
            </div>
            <div class="p-4 bg-white rounded-b-lg">
                <form onsubmit="disableButton(this)" action="{{ route('suplemen_program_studi.store') }}" method="POST"
                    enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label for="matakuliah" class="block font-medium">Matakuliah</label>
                        <input type="file"
                            class="@error('matakuliah') border-red-500 file:border-red-500 @enderror {{ !$errors->has('matakuliah') ? 'border-gray-400' : '' }} block w-full text-sm text-gray-500 border rounded-lg file:mr-4 file:py-2 file:px-6 file:border-0 file:text-sm file:font-semibold file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-100"
                            id="matakuliah" name="matakuliah" accept=".xlsx,.xls" required onchange="readExcelFile(event)">
                        <small class="text-red-500">.xlsx, .xls</small>
                    </div>
                    <div>
                        <label for="dokumen_MBKM" class="block font-medium">Dokumen MBKM</label>
                        <input type="file"
                            class="@error('dokumen_MBKM') border-red-500 file:border-red-500 @enderror {{ !$errors->has('dokumen_MBKM') ? 'border-gray-400' : '' }} block w-full text-sm text-gray-500 border rounded-lg file:mr-4 file:py-2 file:px-6 file:border-0 file:text-sm file:font-semibold file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-100 "
                            id="dokumen_MBKM" name="dokumen_MBKM" accept=".pdf,.doc,.docx" required>
                        <small class="text-red-500">.pdf, .doc, .docx</small>
                    </div>
                    <div class="flex justify-end mt-2">
                        <button type="submit" id="submit-button"
                            class="text-white px-4 py-2 rounded-md text-sm bg-blue-600 hover:bg-blue-700 transition-colors">
                            <i class="fa fa-upload" aria-hidden="true"></i> Upload
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="pratinjau" class="mb-6 hidden shadow-lg">
        <div class="bg-blue-700 text-white p-4 rounded-t-lg">
            <h2 class="text-lg font-bold">Pratinjau Matakuliah</h2>
        </div>
        <div class="p-4 overflow-x-auto bg-white rounded-b-lg">
            <table id="excelPreview" class="w-full border-collapse border border-gray-300 text-left"></table>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        @if (session('error'))
            iziToast.error({
                title: 'Error',
                message: '{{ session('error') }}',
                position: 'topRight'
            });
        @endif

        function disableButton(form) {
            const button = form.querySelector('#submit-button');
            button.disabled = true;
            button.innerText = 'Menyimpan...';
            button.style.cursor = 'not-allowed';

            document.getElementById('loading-overlay').classList.remove('hidden');
        }

        function readExcelFile(event) {
            const file = event.target.files[0];
            const reader = new FileReader();

            reader.onload = function(event) {
                const data = event.target.result;
                const workbook = XLSX.read(data, {
                    type: 'binary'
                });

                // Ambil nama sheet pertama
                const sheetName = workbook.SheetNames[0];
                const sheet = workbook.Sheets[sheetName];

                // Konversi ke array objek
                const rows = XLSX.utils.sheet_to_json(sheet, {
                    defval: ""
                });

                // Cek apakah header kolom sesuai
                const expectedHeaders = ['Semester', 'Nama Mata Kuliah', 'Teori', 'Praktikum', 'SKS', 'Keterangan'];
                const actualHeaders = Object.keys(rows[0] || {});

                const missingHeaders = expectedHeaders.filter(header => !actualHeaders.includes(header));
                if (missingHeaders.length > 0) {
                    iziToast.error({
                        title: 'Format Error',
                        message: `Kolom berikut tidak ditemukan: ${missingHeaders.join(', ')}`,
                        position: 'topRight'
                    });
                    document.getElementById('pratinjau').classList.add('hidden');
                    document.getElementById('excelPreview').innerHTML = '';
                    event.target.value = ''; // Reset file input
                    return;
                }

                // Tampilkan preview
                document.getElementById('pratinjau').classList.remove('hidden');
                let htmlstr = `
            <thead>
                <tr class='bg-gray-200'>
                    <th class='border p-2'>Semester</th>
                    <th class='border p-2'>Nama Mata Kuliah</th>
                    <th class='border p-2'>Teori</th>
                    <th class='border p-2'>Praktikum</th>
                    <th class='border p-2'>SKS</th>
                    <th class='border p-2'>Keterangan</th>
                </tr>
            </thead>
            <tbody>`;

                rows.forEach(row => {
                    htmlstr += `<tr class='border'>
                <td class='border p-2 text-center'>${row['Semester']}</td>
                <td class='border p-2'>${row['Nama Mata Kuliah']}</td>
                <td class='border p-2 text-center'>${row['Teori']}</td>
                <td class='border p-2 text-center'>${row['Praktikum']}</td>
                <td class='border p-2 text-center'>${row['SKS']}</td>
                <td class='border p-2'>${row['Keterangan']}</td>
            </tr>`;
                });

                htmlstr += `</tbody>`;
                document.getElementById('excelPreview').innerHTML = htmlstr;
            };

            reader.onerror = function(event) {
                console.error("File could not be read! Code " + event.target.error.code);
                iziToast.error({
                    title: 'File Error',
                    message: 'File tidak bisa dibaca. Silakan coba lagi.',
                    position: 'topRight'
                });
            };

            reader.readAsBinaryString(file);
        }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.9/xlsx.full.min.js"></script>
@endsection

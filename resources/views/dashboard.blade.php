@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="flex itmems-center space-x-4">
        <img src="{{ asset('Asset/img/logo_itats.webp') }}" alt="Logo" class="w-36 h-auto">
        <div>
            <h2 class="text-2xl font-bold">REPODIGI-LED INFOR</h2>
            <p class="text-gray-600">
                Aplikasi Penyimpanan Digital Terpusat LAPORAN EVALUASI DIRI<br>
                JURUSAN TEKNIK INFORMATIKA<br>
                FAKULTAS TEKNIK ELEKTRO DAN TEKNOLOGI INFORMASI<br>
                INSTITUT TEKNOLOGI ADHI TAMA SURABAYA
            </p>
        </div>
    </div>
    <hr class="my-4">

    <div class="flex flex-wrap justify-between space-x-4 md:space-x-8">
        <div class="w-full mb-2 md:w-[20%]">
            <label for="periode" class="block font-bold">Pilih Periode</label>
            <select name="periode" id="periode" class="block w-full p-2 border rounded-md" onchange="toggleInput()">
                <option value="" disabled {{ session('periode') ? '' : 'selected' }}>Pilih Periode</option>
                @foreach ($periodes as $periode)
                    <option value="{{ $periode->periode }}"
                        {{ session('periode') === $periode->periode ? 'selected' : '' }}>{{ $periode->periode }}</option>
                @endforeach
                <option value="other">New Periode</option>
            </select>
            <input type="text" id="new_periode" class="mt-2 p-2 border min-w-full rounded-md hidden"
                placeholder="Example: 2024-2025" onblur="savePeriode()">
        </div>
        <div class="w-full md:w-auto text-right">
            <div class="bg-blue-500 text-white p-4 rounded-lg shadow-md">
                <h4 class="text-lg font-bold">Total Pengguna</h4>
                <p>Pengguna Terdaftar {{ $totalPengguna }}</p>
            </div>
        </div>
    </div>

    @php
        $menuItems = [
            ['route' => 'identitas_pengusul.index', 'icon' => 'fas fa-user', 'name' => 'Identitas Pengusul'],
            [
                'route' => 'identitas_tim_penyusun.index',
                'icon' => 'fas fa-users',
                'name' => 'Identitas Tim Penyusun LED',
            ],
            ['route' => 'kataPengantar.index', 'icon' => 'fas fa-pen', 'name' => 'Kata Pengantar'],
            ['route' => 'ringkasanEksekutif.index', 'icon' => 'fas fa-clipboard', 'name' => 'Ringkasan Eksekutif'],
            ['route' => 'pendahuluan.index', 'icon' => 'fas fa-lightbulb', 'name' => 'Pendahuluan'],
            ['route' => 'laporan_evaluasi_diri', 'icon' => 'fas fa-book', 'name' => 'Laporan Evaluasi Diri'],
        ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
        @foreach ($menuItems as $item)
            <a href="{{ route($item['route']) }}" class="menu-item">
                <i class="{{ $item['icon'] }} text-xl text-blue-500 hover:text-white"></i>
                <h5 class="font-bold text-black">{{ $item['name'] }}</h5>
            </a>
        @endforeach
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

        @if (session('warning'))
            console.log("Session warning ditemukan: {{ session('warning') }}");
            iziToast.warning({
                title: 'Peringatan',
                message: '{{ session('warning') }}',
                position: 'topRight',
                timeout: 5000,
                color: '#F2C464'
            });
        @endif

        function toggleInput() {
            var select = document.getElementById('periode');
            var input = document.getElementById('new_periode');
            if (select.value === 'other') {
                input.classList.remove('hidden');
                input.focus();
            } else {
                savePeriode();
                input.classList.add('hidden');
            }
        }

        function savePeriode() {
            var select = document.getElementById('periode');
            var periode = select.value === 'other' ? document.getElementById('new_periode').value : select.value;

            if (periode.trim() === '' || periode.trim() === 'other') {
                alert('Silakan masukkan periode yang valid.');
                return;
            }

            var periodePattern = /^\d{4}-\d{4}$/;
            if (!periodePattern.test(periode)) {
                alert('Format periode harus sesuai format TTTT-TTTT (contoh: 2023-2024).');
                return;
            }

            fetch('/save-periode', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    periode: periode
                })
            })
            .then(response => {
                if (response.ok) {
                    return response.json();
                }
                throw new Error('Terjadi kesalahan saat menyimpan periode.');
            })
            .then(data => {
                iziToast.success({
                    title: 'Berhasil',
                    message: 'Periode berhasil disimpan',
                    position: 'topRight',
                    timeout: 5000
                });
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            })
            .catch(error => {
                iziToast.error({
                    title: 'Error',
                    message: error.message,
                    position: 'topRight',
                    timeout: 5000
                });
            });
        }
    </script>
@endsection

@section('styles')
    <style>
        .menu-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            background-color: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s, color 0.3s, transform 0.2s;
        }

        .menu-item:hover {
            background-color: #f8b501;
            color: white;
            transform: scale(1.05);
        }

        .menu-item i {
            font-size: 30px;
            margin-bottom: 10px;
            transition: color 0.3s;
        }

        .menu-item:hover i {
            color: white;
        }
    </style>
@endsection

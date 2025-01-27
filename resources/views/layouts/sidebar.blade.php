<div class="sidebar col-md-2 text-light vh-100">
    <div class="mt-3 text-center">
        <img src="{{ asset('Asset/Img/user1.png') }}" alt="User" class="rounded-circle" width="100">
        <h5 class="mt-2">Hi {{ $username ?? 'Guest' }}!</h5>
    </div>
    <hr class="bg-light">
    <ul class="nav flex-column">
        <li class="nav-item my-2">
            <a href="{{ route('dashboard') }}" class="nav-link text-light">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </li>
        <li class="nav-item dropdown my-2">
            <a href="#" class="nav-link text-light dropdown-toggle" id="kerangkaDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-box"></i> Kerangka
            </a>
            <ul class="dropdown-menu" aria-labelledby="kerangkaDropdown">
                <li><a class="dropdown-item" href="{{ route('kerangka.evaluasi_diri_dan _pengembangan') }}">Evaluasi Diri & Pengembangan</a></li>
                <li><a class="dropdown-item" href="{{ route('kerangka.konsep_evaluasi_diri') }}">Konsep Evaluasi Diri</a></li>
                <li><a class="dropdown-item" href="{{ route('kerangka.indikator_kinerja')}}">Indikator Kinerja dan Kualitas</a></li>
                <li><a class="dropdown-item" href="{{ route('kerangka.langkah_penyusunan')}}">Langkah-langkah Penyusunan</a></li>
                <li><a class="dropdown-item" href="{{ route('penetapan_tim_penyusun.index') }}">Pelaksanaan Penyusunan</a></li>
            </ul>
        </li>
        <!-- Struktur Laporan Dropdown -->
        <li class="nav-item dropdown my-2">
            <a href="#" class="nav-link text-light dropdown-toggle" id="strukturDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-box"></i> Struktur Laporan
            </a>
            <ul class="dropdown-menu" aria-labelledby="strukturDropdown">
                <li>
                    <a class="dropdown-item" href="{{ route('pendahuluan.index')}}">Pendahuluan</a>
                    {{-- <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Dasar Penyusunan</a></li>
                        <li><a class="dropdown-item" href="#">Tim Penyusun dan Tanggungjawabnya</a></li>
                        <li><a class="dropdown-item" href="#">Mekanisme Kerja Penyusunan LED</a></li>
                    </ul> --}}
                </li>
                <li class="dropdown-submenu">
                    <a href="#" class="dropdown-item dropdown-toggle" id="laporanEvaluasiDropdown">Laporan Evaluasi Diri</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('kondisi_external.index')}}">Kondisi External</a></li>
                        <li><a class="dropdown-item" href="{{ route('profil_unit.index')}}">Profil Unit Pengelola Program Studi</a></li>                        <li><a class="dropdown-item" href="{{ route('kriteria.c1.index')}}">Kriteria</a></li>
                        <li><a class="dropdown-item" href="#">Suplemen Program Studi</a></li>
                        <li><a class="dropdown-item" href="#">Analisis dan Penetapan Program Pengembangan Unit Pengelola</a></li>
                        <li><a class="dropdown-item" href="{{ route('identitas_pengusul.index')}}">Identitas Pengusul</a></li>
                        <li><a class="dropdown-item" href="{{ route('identitas_tim_penyusun')}}">Identitas Tim Penyusun</a></li>
                    </ul>
                </li>
            </ul>
        </li>
        <li class="nav-item my-2">
            <a href="#" class="nav-link text-light"><i class="fas fa-cogs"></i> Settings</a>
        </li>
        <li class="nav-item my-2">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"class="nav-link text-light"><i class="fas fa-sign-out-alt"></i>Logout</button>
            </form>
        </li>
    </ul>
</div>

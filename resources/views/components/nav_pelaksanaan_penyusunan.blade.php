<nav class="navbar navbar-expand-lg" style="background-color: #f8f9fa;">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('penetapan-tim-penyusun') ? 'active' : '' }}"
                        href="{{ route('penetapan-tim-penyusun.index') }}">
                    <a class="nav-link {{ request()->is('penetapan-tim-penyusun') ? 'active' : '' }}"
                        href="{{ route('penetapan_tim_penyusun.index') }}">
                        Penetapan Tim Penyusun
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('jadwal-kegiatan') ? 'active' : '' }}"
                        href="{{ route('jadwal-kegiatan.index') }}">
                    <a class="nav-link {{ request()->is('jadwal-kegiatan') ? 'active' : '' }}"
                        href="{{ route('jadwal_kegiatan.index') }}">
                        Jadwal Kegiatan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('pembagian-tugas') ? 'active' : '' }}"
                        href="{{ route('pembagian-tugas.index') }}">
                    <a class="nav-link {{ request()->is('pembagian-tugas') ? 'active' : '' }}"
                        href="{{ route('pembagian_tugas.index') }}">
                        Pembagian Tugas
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>


{{--
<nav class="navbar navbar-expand-lg" style="background-color: #f8f9fa;">
    <div class="container-fluid">
        <ul class="nav nav-tabs" id="nav-tabs">
            <li class="nav-item">
                <a class="nav-link active" href="#" data-target="penetapan_tim_penyusun">Penetapan Tim Penyusun</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" data-target="jadwal_kegiatan">Jadwal Kegiatan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" data-target="pembagian_tugas">Pembagian Tugas</a>
            </li>
        </ul>
    </div>
</nav> --}}

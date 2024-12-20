<nav class="navbar navbar-expand-lg" style="background-color: #f8f9fa;">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('c1') ? 'active' : '' }}"
                        href="{{ route('c1.index') }}">
                        C.1
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('c2') ? 'active' : '' }}"
                        href="{{ route('c2.index') }}">
                        C.2
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('c3') ? 'active' : '' }}"
                        href="{{ route('c3.index') }}">
                        C.3
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('c4') ? 'active' : '' }}"
                        href="{{ route('c4.index') }}">
                        C.4
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('c5') ? 'active' : '' }}"
                        href="{{ route('c5.index') }}">
                        C.5
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('c6') ? 'active' : '' }}"
                        href="{{ route('c6.index') }}">
                        C.6
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('c7') ? 'active' : '' }}"
                        href="{{ route('c7.index') }}">
                        C.7
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('c8') ? 'active' : '' }}"
                        href="{{ route('c8.index') }}">
                        C.8
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('c9') ? 'active' : '' }}"
                        href="{{ route('c9.index') }}">
                        C.9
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

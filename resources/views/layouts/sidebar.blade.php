<button data-drawer-target="sidebar-multi-level-sidebar" data-drawer-toggle="sidebar-multi-level-sidebar"
    aria-controls="sidebar-multi-level-sidebar" type="button"
    class="inline-flex items-center p-2 mt-2 ms-3 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
    <span class="sr-only">Open sidebar</span>
    <svg class="w-6 h-6" aria-hidden="true" tabindex="-1" fill="currentColor" viewBox="0 0 20 20"
        xmlns="http://www.w3.org/2000/svg">
        <path clip-rule="evenodd" fill-rule="evenodd"
            d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
        </path>
    </svg>
</button>

<aside id="sidebar-multi-level-sidebar"
    class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0"
    aria-label="Sidebar">
    <div class="overflow-y-scroll bg-blue-800 h-full min-w-full px-3 py-4">
        <!-- Profile Section -->
        <div class="flex flex-col items-center pb-4 mb-4 border-b border-gray-200 dark:border-gray-700">
            <img class="w-24 h-24 mb-2 rounded-full shadow-lg"
                src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" alt="user photo">
            <h5 class="text-base font-medium text-white">{{ Auth::user()->name }}</h5>
        </div>
        <ul class="space-y-2 font-normal">
            <li>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center p-2 text-white rounded-lg hover:bg-blue-700 group active:bg-blue-700">
                    <i class="fas fa-tachometer-alt w-5 h-5 text-gray-400 group-hover:text-white"></i>
                    <span class="ms-3">Dashboard</span>
                </a>
            </li>
            <li>
                <button type="button"
                    class="relative flex items-center w-full p-2 text-white transition duration-75 rounded-lg group hover:bg-blue-700 active:bg-blue-700 z-10"
                    aria-controls="strukturDropdown" data-collapse-toggle="strukturDropdown">
                    <i class="fas fa-th-large w-5 h-5 text-gray-400 group-hover:text-white"></i>
                    <span class="flex-1 ms-3 text-left whitespace-nowrap">Struktur Laporan</span>
                    <i class="fas fa-chevron-down w-3 h-3"></i>
                </button>
                <ul id="strukturDropdown"
                    class="hidden py-2 space-y-2 bg-blue-900 inset-shadow-lg inset-shadow-indigo-500 relative -top-2 rounded-lg z-0 transition-height overflow-hidden">
                    <li>
                        <a href="{{ route('pendahuluan.index') }}"
                            class="mt-2 flex items-center w-full p-2 text-white transition duration-75 rounded-lg pl-11 group hover:bg-blue-700 active:bg-blue-700">Pendahuluan</a>
                    </li>
                    <div class="border-b border-gray-400 w-44 mx-auto"></div>
                    <li>
                        <a href="{{ route('laporan_evaluasi_diri') }}"
                            class="flex items-center w-full p-2 text-white transition duration-75 rounded-lg pl-11 group hover:bg-blue-700 active:bg-blue-700">Laporan
                            Evaluasi Diri</a>
                    </li>
                </ul>
            </li>
            <li>
                <button type="button"
                    class="relative flex items-center w-full p-2 text-white transition duration-75 rounded-lg group hover:bg-blue-700 active:bg-blue-700 z-10"
                    aria-controls="kerangkaDropdown" data-collapse-toggle="kerangkaDropdown">
                    <i class="fas fa-th-large w-5 h-5 text-gray-400 group-hover:text-white"></i>
                    <span class="flex-1 ms-3 text-left whitespace-nowrap">Kerangka</span>
                    <i class="fas fa-chevron-down w-3 h-3"></i>
                </button>
                <ul id="kerangkaDropdown"
                    class="hidden py-2 space-y-2 bg-blue-900 shadow-inner relative -top-2 rounded-lg z-0 transition-height overflow-hidden">
                    <li>
                        <a href="{{ route('kerangka.evaluasi_diri_dan _pengembangan') }}"
                            class="mt-2 flex items-center w-full p-2 text-white transition duration-75 rounded-lg pl-11 group hover:bg-blue-700 active:bg-blue-700">
                            Evaluasi Diri & Pengembangan
                        </a>
                    </li>
                    <div class="border-b border-gray-400 w-44 mx-auto"></div>
                    <li>
                        <a href="{{ route('kerangka.konsep_evaluasi_diri') }}"
                            class="flex items-center w-full p-2 text-white transition duration-75 rounded-lg pl-11 group hover:bg-blue-700 active:bg-blue-700">
                            Konsep Evaluasi Diri
                        </a>
                    </li>
                    <div class="border-b border-gray-400 w-44 mx-auto"></div>
                    <li>
                        <a href="{{ route('kerangka.indikator_kinerja') }}"
                            class="flex items-center w-full p-2 text-white transition duration-75 rounded-lg pl-11 group hover:bg-blue-700 active:bg-blue-700">
                            Indikato Kinerja dan Kualitas
                        </a>
                    </li>
                    <div class="border-b border-gray-400 w-44 mx-auto"></div>
                    <li>
                        <a href="{{ route('kerangka.langkah_penyusunan') }}"
                            class="flex items-center w-full p-2 text-white transition duration-75 rounded-lg pl-11 group hover:bg-blue-700 active:bg-blue-700">
                            Langkah-langkah Penyusun
                        </a>
                    </li>
                    <div class="border-b border-gray-400 w-44 mx-auto"></div>
                    <li>
                        <a href="{{ route('penetapan_tim_penyusun.index') }}"
                            class="flex items-center w-full p-2 text-white transition duration-75 rounded-lg pl-11 group hover:bg-blue-700 active:bg-blue-700">
                            Pelaksanaan Penyusunan
                        </a>
                    </li>
                </ul>
            </li>
            <li>
                <form action="{{ route('logout') }}" method="POST" class="flex items-center p-2 text-white rounded-lg hover:bg-blue-700 group">
                    @csrf
                    <button type="submit" class="flex items-center w-full">
                        <i class="fas fa-sign-out-alt w-5 h-5 text-gray-400 group-hover:text-white"></i>
                        <span class="ms-3">Log Out</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</aside>

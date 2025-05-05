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
    class="fixed top-0 left-0 z-40 w-3xs h-screen transition-transform -translate-x-full sm:translate-x-0"
    aria-label="Sidebar">
    <div class="overflow-y-auto bg-blue-700 h-full min-w-full px-3 py-4">
        <!-- Profile Section -->
        <div class="flex flex-col items-center pb-4 mb-4 border-b border-gray-200">
            <img class="w-24 h-24 mb-2 rounded-full shadow-lg"
                src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" alt="user photo">
            <h5 class="text-base font-medium text-white">{{ Auth::user()->name }}</h5>
        </div>
        <ul class="space-y-2 font-normal">
            <li>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center p-2 text-white rounded-lg hover:bg-blue-600 transition-all duration-200 group @if (request()->route()->getName() == 'dashboard') bg-blue-600 @endif">
                    <svg class="w-5 h-5 text-gray-300 group-hover:text-white @if (request()->route()->getName() == 'dashboard') text-white @endif" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 21">
                        <path d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z"/>
                        <path d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z"/>
                    </svg>
                    <span class="ms-3">Dashboard</span>
                </a>
            </li>
            <li>
                <button type="button" onclick="toggleMenu(this)"
                    class="z-10 relative flex items-center w-full p-2 text-white transition duration-200 rounded-lg group hover:bg-blue-600"
                    aria-controls="strukturDropdown" data-collapse-toggle="strukturDropdown">
                    <span class="icon-wrapper">
                        <!-- Icon Default (Non-Active) -->
                        <svg class="w-6 h-6 text-white icon-inactive" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                d="M7.111 20A3.111 3.111 0 0 1 4 16.889v-12C4 4.398 4.398 4 4.889 4h4.444a.89.89 0 0 1 .89.889v12A3.111 3.111 0 0 1 7.11 20Zm0 0h12a.889.889 0 0 0 .889-.889v-4.444a.889.889 0 0 0-.889-.89h-4.389a.889.889 0 0 0-.62.253l-3.767 3.665a.933.933 0 0 0-.146.185c-.868 1.433-1.581 1.858-3.078 2.12Zm0-3.556h.009m7.933-10.927 3.143 3.143a.889.889 0 0 1 0 1.257l-7.974 7.974v-8.8l3.574-3.574a.889.889 0 0 1 1.257 0Z" />
                        </svg>

                        <!-- Icon Active -->
                        <svg class="w-6 h-6 text-white icon-active hidden" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                d="M20 14h-2.722L11 20.278a5.511 5.511 0 0 1-.9.722H20a1 1 0 0 0 1-1v-5a1 1 0 0 0-1-1ZM9 3H4a1 1 0 0 0-1 1v13.5a3.5 3.5 0 1 0 7 0V4a1 1 0 0 0-1-1ZM6.5 18.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2ZM19.132 7.9 15.6 4.368a1 1 0 0 0-1.414 0L12 6.55v9.9l7.132-7.132a1 1 0 0 0 0-1.418Z" />
                        </svg>
                    </span>
                    <span class="flex-1 ms-3 text-left whitespace-nowrap">Struktur Laporan</span>
                    <i class="fas fa-chevron-down w-3 h-3 transition-transform duration-200"
                        id="strukturDropdownIcon"></i>
                </button>
                <ul id="strukturDropdown"
                    class="py-2 space-y-2 bg-white/10 inset-shadow-lg inset-shadow-indigo-500 relative -top-2 rounded-lg z-0 transition-all duration-200 overflow-hidden @if (request()->route()->getName() == 'pendahuluan.index' || request()->route()->getName() == 'laporan_evaluasi_diri') @else hidden @endif">
                    <li>
                        <a href="{{ route('pendahuluan.index') }}"
                            class="mt-2 flex items-center w-full p-2 text-white transition duration-200 rounded-lg pl-11 group hover:bg-blue-600 @if (request()->route()->getName() == 'pendahuluan.index') bg-blue-600 shadow-md @endif">
                            Pendahuluan
                        </a>
                    </li>
                    <div class="border-b border-gray-400 w-44 mx-auto"></div>
                    <li>
                        <a href="{{ route('laporan_evaluasi_diri') }}"
                            class="flex items-center w-full p-2 text-white transition duration-200 rounded-lg pl-11 group hover:bg-blue-600 @if (request()->route()->getName() == 'laporan_evaluasi_diri') bg-blue-600 shadow-md @endif">
                            Laporan Evaluasi Diri
                        </a>
                    </li>
                </ul>
            </li>
            <li>
                <button type="button" onclick="toggleMenu(this)"
                    class="z-10 relative flex items-center w-full p-2 text-white transition duration-200 rounded-lg group hover:bg-blue-600"
                    aria-controls="kerangkaDropdown" data-collapse-toggle="kerangkaDropdown">
                    <span class="icon-wrapper">
                        <!-- Icon Default (Non-Active) -->
                        <svg class="w-6 h-6 text-white icon-inactive" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5.005 11.19V12l6.998 4.042L19 12v-.81M5 16.15v.81L11.997 21l6.998-4.042v-.81M12.003 3 5.005 7.042l6.998 4.042L19 7.042 12.003 3Z" />
                        </svg>

                        <!-- Icon Active -->
                        <svg class="w-6 h-6 text-white icon-active hidden" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M5.005 10.19a1 1 0 0 1 1 1v.233l5.998 3.464L18 11.423v-.232a1 1 0 1 1 2 0V12a1 1 0 0 1-.5.866l-6.997 4.042a1 1 0 0 1-1 0l-6.998-4.042a1 1 0 0 1-.5-.866v-.81a1 1 0 0 1 1-1ZM5 15.15a1 1 0 0 1 1 1v.232l5.997 3.464 5.998-3.464v-.232a1 1 0 1 1 2 0v.81a1 1 0 0 1-.5.865l-6.998 4.042a1 1 0 0 1-1 0L4.5 17.824a1 1 0 0 1-.5-.866v-.81a1 1 0 0 1 1-1Z"
                                clip-rule="evenodd" />
                            <path
                                d="M12.503 2.134a1 1 0 0 0-1 0L4.501 6.17A1 1 0 0 0 4.5 7.902l7.002 4.047a1 1 0 0 0 1 0l6.998-4.04a1 1 0 0 0 0-1.732l-6.997-4.042Z" />
                        </svg>
                    </span>
                    <span class="flex-1 ms-3 text-left whitespace-nowrap">Kerangka</span>
                    <i class="fas fa-chevron-down w-3 h-3 transition-transform duration-200"
                        id="kerangkaDropdownIcon"></i>
                </button>
                <ul id="kerangkaDropdown"
                    class="py-2 space-y-2 bg-white/10 shadow-inner relative -top-2 rounded-lg z-0 transition-all duration-200 overflow-hidden @if (request()->route()->getName() == 'kerangka.evaluasi_diri_dan _pengembangan' ||
                            request()->route()->getName() == 'kerangka.konsep_evaluasi_diri' ||
                            request()->route()->getName() == 'kerangka.indikator_kinerja' ||
                            request()->route()->getName() == 'kerangka.langkah_penyusunan' ||
                            request()->route()->getName() == 'penetapan_tim_penyusun.index') @else hidden @endif">
                    <li>
                        <a href="{{ route('kerangka.evaluasi_diri_dan _pengembangan') }}"
                            class="mt-2 flex items-center w-full p-2 text-white transition duration-200 rounded-lg pl-11 group hover:bg-blue-600 @if (request()->route()->getName() == 'kerangka.evaluasi_diri_dan _pengembangan') bg-blue-600 shadow-md @endif">
                            Evaluasi Diri & Pengembangan
                        </a>
                    </li>
                    <div class="border-b border-gray-400 w-44 mx-auto"></div>
                    <li>
                        <a href="{{ route('kerangka.konsep_evaluasi_diri') }}"
                            class="flex items-center w-full p-2 text-white transition duration-200 rounded-lg pl-11 group hover:bg-blue-600 @if (request()->route()->getName() == 'kerangka.konsep_evaluasi_diri') bg-blue-600 shadow-md @endif">
                            Konsep Evaluasi Diri
                        </a>
                    </li>
                    <div class="border-b border-gray-400 w-44 mx-auto"></div>
                    <li>
                        <a href="{{ route('kerangka.indikator_kinerja') }}"
                            class="flex items-center w-full p-2 text-white transition duration-200 rounded-lg pl-11 group hover:bg-blue-600 @if (request()->route()->getName() == 'kerangka.indikator_kinerja') bg-blue-600 shadow-md @endif">
                            Indikator Kinerja dan Kualitas
                        </a>
                    </li>
                    <div class="border-b border-gray-400 w-44 mx-auto"></div>
                    <li>
                        <a href="{{ route('kerangka.langkah_penyusunan') }}"
                            class="flex items-center w-full p-2 text-white transition duration-200 rounded-lg pl-11 group hover:bg-blue-600 @if (request()->route()->getName() == 'kerangka.langkah_penyusunan') bg-blue-600 shadow-md @endif">
                            Langkah-langkah Penyusun
                        </a>
                    </li>
                    <div class="border-b border-gray-400 w-44 mx-auto"></div>
                    <li>
                        <a href="{{ route('penetapan_tim_penyusun.index') }}"
                            class="flex items-center w-full p-2 text-white transition duration-200 rounded-lg pl-11 group hover:bg-blue-600 @if (request()->route()->getName() == 'penetapan_tim_penyusun.index') bg-blue-600 shadow-md @endif">
                            Pelaksanaan Penyusunan
                        </a>
                    </li>
                </ul>
            </li>
            <li>
                <form action="{{ route('logout') }}" method="POST"
                    class="flex items-center p-2 text-white rounded-lg hover:bg-blue-600 transition-all duration-200 group">
                    @csrf
                    <button type="submit" class="flex items-center w-full">
                        <i class="fas fa-sign-out-alt w-5 h-5 text-gray-300 group-hover:text-white"></i>
                        <span class="ms-3">Log Out</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</aside>

<script>
    function toggleMenu(button) {
        let isActive = button.getAttribute("aria-selected") === "true";

        button.setAttribute("aria-selected", isActive ? "false" : "true");

        let iconActive = button.querySelector(".icon-active");
        let iconInactive = button.querySelector(".icon-inactive");

        if (isActive) {
            iconActive.classList.add("hidden");
            iconInactive.classList.remove("hidden");
        } else {
            iconActive.classList.remove("hidden");
            iconInactive.classList.add("hidden");
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const strukturDropdown = document.getElementById('strukturDropdown');
        const kerangkaDropdown = document.getElementById('kerangkaDropdown');
        let strukturOpen = strukturDropdown ? !strukturDropdown.classList.contains('hidden') : false;
        let kerangkaOpen = kerangkaDropdown ? !kerangkaDropdown.classList.contains('hidden') : false;
        const strukturDropdownIcon = document.getElementById('strukturDropdownIcon');
        const kerangkaDropdownIcon = document.getElementById('kerangkaDropdownIcon');
        const strukturButton = document.querySelector('[data-collapse-toggle="strukturDropdown"]');
        const kerangkaButton = document.querySelector('[data-collapse-toggle="kerangkaDropdown"]');

        // Function to update button state
        function updateButtonState(button, dropdown, icon, isOpen) {
            const isSubmenuActive = shouldKeepActive(button);

            if (isOpen || isSubmenuActive) {
                button.classList.add('bg-blue-600', 'shadow-md');
                const menuIcon = button.querySelector('.fas.fa-th-large');
                if (menuIcon) {
                    menuIcon.classList.add('text-white');
                    menuIcon.classList.remove('text-gray-300');
                }
                icon.classList.toggle('rotate-180', isOpen);
            } else {
                button.classList.remove('bg-blue-600', 'shadow-md');
                const menuIcon = button.querySelector('.fas.fa-th-large');
                if (menuIcon) {
                    menuIcon.classList.remove('text-white');
                    menuIcon.classList.add('text-gray-300');
                }
                icon.classList.remove('rotate-180');
            }
        }

        // Function to check if button should stay active based on route
        function shouldKeepActive(button) {
            const currentRoute = '{{ request()->route()->getName() }}';
            if (button === strukturButton) {
                return ['pendahuluan.index', 'laporan_evaluasi_diri'].includes(currentRoute);
            } else if (button === kerangkaButton) {
                return ['kerangka.evaluasi_diri_dan_pengembangan',
                    'kerangka.konsep_evaluasi_diri',
                    'kerangka.indikator_kinerja',
                    'kerangka.langkah_penyusunan',
                    'penetapan_tim_penyusun.index'
                ].includes(currentRoute);
            }
            return false;
        }

        // Initial state check and setup
        if (strukturDropdown && strukturButton && strukturDropdownIcon) {
            strukturButton.addEventListener('click', function() {
                strukturOpen = !strukturOpen; // Toggle state
                strukturDropdown.classList.toggle('hidden');
                updateButtonState(strukturButton, strukturDropdown, strukturDropdownIcon, strukturOpen);
            });

            updateButtonState(strukturButton, strukturDropdown, strukturDropdownIcon, strukturOpen);
        }

        if (kerangkaDropdown && kerangkaButton && kerangkaDropdownIcon) {
            kerangkaButton.addEventListener('click', function() {
                kerangkaOpen = !kerangkaOpen; // Toggle state
                kerangkaDropdown.classList.toggle('hidden');
                updateButtonState(kerangkaButton, kerangkaDropdown, kerangkaDropdownIcon, kerangkaOpen);
            });

            updateButtonState(kerangkaButton, kerangkaDropdown, kerangkaDropdownIcon, kerangkaOpen);
        }
    });
</script>

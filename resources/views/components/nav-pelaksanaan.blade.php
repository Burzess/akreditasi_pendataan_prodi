    <nav class="overflow-x-auto bg-gray-100 p-4">
        <div class="container mx-auto relative">
            <ul id="kriteria-list" class="inline-flex space-x-2 relative z-10 whitespace-nowrap">
                @php
                    $items = [
                        ['title' => 'Penetapan Tim Penyusun', 'url' => route('penetapan_tim_penyusun.index'), 'route' => 'penetapan_tim_penyusun.*'],
                        ['title' => 'Jadwal Kegiatan', 'url' => route('jadwal_kegiatan.index'), 'route' => 'jadwal_kegiatan.*'],
                        ['title' => 'Pembagian Tugas', 'url' => route('pembagian_tugas.index'), 'route' => 'pembagian_tugas.*']
                    ];
                @endphp
                @foreach ($items as $item)
                    <li class="flex-shrink-0">
                        <a href="{{ $item['url'] }}"
                            class="px-4 py-2 z-50 border border-b-0 border-gray-300 rounded-t-lg text-blue-600 
                            {{ Request::routeIs($item['route']) ? 'bg-white border-b-white' : 'hover:bg-gray-200' }}">
                            {{ $item['title'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="absolute w-full mt-1 border-b-2 z-0 border-gray-300"></div>
        </div>
    </nav>
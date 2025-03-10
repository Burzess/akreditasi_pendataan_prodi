<div class="overflow-x-auto">
    <nav class="bg-gray-100 p-4">
        <div class="container mx-auto relative">
            <ul id="kriteria-list" class="inline-flex space-x-2 relative z-10">
                @if (!empty($allKriterias) && $allKriterias->count())
                    @foreach ($allKriterias as $index => $kriteria)
                        <li>
                            <a href="{{ route('kriteria.show', $kriteria->id) }}"
                                class="px-4 py-2 z-50 border border-b-0 border-gray-300 rounded-t-lg text-blue-600 
                                {{ $kriteria->id == $kriteriaId ? 'bg-white border-b-white' : 'hover:bg-gray-200' }}">
                                C.{{ $index + 1 }}
                            </a>
                        </li>
                    @endforeach
                @else
                    <li>
                        <span class="px-4 py-2 text-gray-500">No Data Available</span>
                    </li>
                @endif
            </ul>
            <div class="absolute w-full mt-1 border-b-2 z-0 border-gray-300"></div>
        </div>
    </nav>
</div>

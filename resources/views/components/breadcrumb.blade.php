@props(['items' => []])

<nav class="flex py-3 text-gray-700 rounded-lg" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-3">
        @foreach ($items as $index => $item)
            <li class="inline-flex items-center">
                @if ($index !== count($items) - 1)
                    <a href="{{ $item['url'] }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                        @if ($index === 0)
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 2a1 1 0 00-.7.3l-7 7a1 1 0 001.4 1.4L4 10.4V17a1 1 0 001 1h3a1 1 0 001-1v-3a1 1 0 112 0v3a1 1 0 001 1h3a1 1 0 001-1v-6.6l.3.3a1 1 0 001.4-1.4l-7-7A1 1 0 0010 2z"></path>
                            </svg>
                        @endif
                        {{ $item['label'] }}
                    </a>
                    <svg class="w-6 h-6 text-gray-400 ml-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M6.293 14.707a1 1 0 010-1.414L10.586 10 6.293 5.707a1 1 0 111.414-1.414l5 5a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                @else
                    <span class="text-sm font-medium text-gray-500">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>

<div class="border-b-2 border-gray-300"></div>

<nav class="navbar navbar-expand-lg" style="background-color: #f8f9fa;">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="nav nav-tabs">
                    @if (!empty($allKriterias) && $allKriterias->count())
                        @foreach ($allKriterias as $index => $kriteria)
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('kriteria/'.$kriteria->id) ? 'active' : '' }}"
                                    href="{{ route('kriteria.show', $kriteria->id) }}">
                                    C.{{ $index + 1 }}
                                </a>
                            </li>
                        @endforeach
                    @else
                        <li class="nav-item">
                            <span class="nav-link disabled">No Data Available</span>
                        </li>
                    @endif
                </ul>
        </div>
    </div>
</nav>
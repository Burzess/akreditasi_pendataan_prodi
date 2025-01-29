@extends('layouts.app')

@section('title', 'Kata Pengantar')

@section('content')
<div class="container mt-3">
    <h1 class="mb-3" style="color: goldenrod;">Kata Pengantar</h1>

    <div class="d-flex justify-content-between align-items-center">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kata Pengantar</li>
            </ol>
        </nav>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
    </div>
    <hr>

    @if ($kataPengantar)
        <p style="font-weight: bold; font-size: 11pt;">
            Dibuat oleh: {{ $kataPengantar->createdBy->name ?? 'Tidak diketahui' }} pada
            {{ \Carbon\Carbon::parse($kataPengantar->created_at)->translatedFormat('l, F j, Y') }}
            @if($kataPengantar->created_at != $kataPengantar->updated_at)
                <br> Diperbarui pada {{ \Carbon\Carbon::parse($kataPengantar->updated_at)->translatedFormat('l, F j, Y') }}
            @endif
        </p>
    @endif

    <!-- Container Kata Pengantar -->
    <div class="box p-3 mx-auto" style="max-width: 1000px; border-radius: 10px; border: 1px; box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.2);">
        <h3 class="mb-3 text-center">Kata Pengantar</h3>

        <!-- Konten Kata Pengantar -->
        <div id="preface-content" class="p-3 text-break" 
             style="max-width: 900px; word-wrap: break-word; overflow-wrap: break-word; overflow: auto;">
            {!! $kataPengantar->content ?? 'Belum ada kata pengantar yang tersedia.' !!}
        </div>

        <!-- Tombol Create/Update dipindahkan ke kanan -->
        <div class="d-flex justify-content-end">
            @if ($kataPengantar)
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#prefaceModal">
                    Perbarui Kata Pengantar
                </button>
            @else
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#prefaceModal">
                    Buat Kata Pengantar
                </button>
            @endif
        </div>

        <!-- Modal Bootstrap untuk Create/Update Kata Pengantar -->
        <div class="modal fade" id="prefaceModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">
                            {{ $kataPengantar ? 'Perbarui Kata Pengantar' : 'Buat Kata Pengantar' }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ $kataPengantar ? route('kataPengantar.update', $kataPengantar->id) : route('kataPengantar.store') }}" method="post">
                            @csrf
                            @if ($kataPengantar)
                                @method('PUT')
                            @endif
                            <textarea name="content" id="modal-content" class="form-control">{{ $kataPengantar->content ?? '' }}</textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">{{ $kataPengantar ? 'Perbarui' : 'Buat' }}</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <!-- CKEditor untuk editor teks -->
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            ClassicEditor
                .create(document.querySelector('#modal-content'))
                .then(editor => {
                    editor.model.document.on('change:data', () => {
                        document.querySelector('#modal-content').value = editor.getData();
                    });
                })
                .catch(error => {
                    console.error(error);
                });
        });
    </script>
</div>
@endsection

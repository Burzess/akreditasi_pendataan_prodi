@extends('layouts.app')

@section('title', 'Ringkasan Eksekutif')

@section('content')
<div class="container mt-3">
    <h1 class="mb-3" style="color: goldenrod;">Ringkasan Eksekutif</h1>

    <div class="d-flex justify-content-between align-items-center">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Ringkasan Eksekutif</li>
            </ol>
        </nav>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
    </div>
    <hr>

    @if ($ringkasanEksekutif)
        <p style="font-weight: bold; font-size: 11pt;">Di buat oleh: {{ $ringkasanEksekutif->createdBy->name ?? 'Tidak diketahui' }} pada
            {{ \Carbon\Carbon::parse($ringkasanEksekutif->created_at)->translatedFormat('l, F j, Y') }}
            @if($ringkasanEksekutif->created_at != $ringkasanEksekutif->updated_at)
                <br> Diperbarui pada {{ \Carbon\Carbon::parse($ringkasanEksekutif->updated_at)->translatedFormat('l, F j, Y') }}
            @endif
    @endif

    <!-- Container Kata Pengantar -->
    <div class="box p-3 mx-auto" style="max-width: 1000px; border-radius: 10px; border: 1px; box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.2);">
        <h3 class="mb-3 text-center">Ringkasan Eksekutif</h3>
        
        <!-- Konten Kata Pengantar -->
        <div id="preface-content" style="max-width: 900px; word-wrap: break-word; overflow-wrap: break-word; overflow: auto;">
            {!! $ringkasanEksekutif->content ?? 'Belum ada Ringkasan Eksekutif yang tersedia.' !!}
        </div>

        <div class="d-flex justify-content-end">
        @if ($ringkasanEksekutif)
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#prefaceModal">Perbarui Ringkasan
                Eksekutif</button>
        @else
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#prefaceModal">Buat Ringkasan
                Eksekutif</button>
        @endif
        </div>

        <!-- Modal Bootstrap untuk Create/Update Ringkasan Eksekutif -->
        <div class="modal fade" id="prefaceModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">
                            {{ $ringkasanEksekutif ? 'Perbarui Ringkasan Eksekutif' : 'Buat Ringkasan Eksekutif' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form
                            action="{{ $ringkasanEksekutif ? route('ringkasanEksekutif.update', $ringkasanEksekutif->id) : route('ringkasanEksekutif.store') }}"
                            method="post">
                            @csrf
                            @if ($ringkasanEksekutif)
                                @method('PUT')
                            @endif
                            <textarea name="content" id="modal-content" class="form-control">{{ $ringkasanEksekutif->content ?? '' }}</textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">{{ $ringkasanEksekutif ? 'Perbarui' : 'Buat' }}</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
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
@endsection

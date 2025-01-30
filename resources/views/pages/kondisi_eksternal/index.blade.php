@extends('layouts.app')

@section('title', 'Kondisi Eksternal')

@section('content')
<div class="container mt-3">

    <h1 class="mb-3" style="color:goldenrod">Kondisi Eksternal</h1>
    <div class="d-flex justify-content-between align-items-center">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('laporan_evaluasi_diri') }}">Laporan Evaluasi Diri</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kondisi Eksternal</li>
            </ol>
        </nav>
        <a href="{{ route('laporan_evaluasi_diri') }}" class="btn btn-secondary">Kembali</a>
    </div>
    <hr>

    @if ($kondisiEksternal)
    <p style="font-weight: bold; font-size: 11pt;">Di buat oleh: {{ $kondisiEksternal->createdBy->name ?? 'Tidak diketahui' }} pada
        {{ \Carbon\Carbon::parse($kondisiEksternal->created_at)->translatedFormat('l, F j, Y') }}
        @if($kondisiEksternal->created_at != $kondisiEksternal->updated_at)
            <br>Di perbarui pada {{ \Carbon\Carbon::parse($kondisiEksternal->updated_at)->translatedFormat('l, F j, Y') }}
        @endif
    </p>
    @endif

    <div class="box p-3 mx-auto" style="max-width: 1000px; border-radius: 10px; border: 1px; box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.2);">
        <h3 class="mb-3 text-center">Kondisi Eksternal</h3>

        <div id="kondisi-eksternal-content" class="p-3 text-break" 
             style="max-width: 900px; word-wrap: break-word; overflow-wrap: break-word; overflow: auto;">
            {!! $kondisiEksternal->content ?? 'Belum ada kondisi eksternal yang tersedia.' !!}
        </div>

        <div class="d-flex justify-content-end">
            @if ($kondisiEksternal)
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kondisiEksternalModal">Perbarui Kondisi
                    Eksternal</button>
            @else
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#kondisiEksternalModal">Buat Kondisi
                    Eksternal</button>
            @endif
        </div>
    
        <!-- Modal Bootstrap untuk Create/Update Kondisi Eksternal -->
        <div class="modal fade" id="kondisiEksternalModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">
                            {{ $kondisiEksternal ? 'Perbarui Kondisi Eksternal' : 'Buat Kondisi Eksternal' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form
                            action="{{ $kondisiEksternal ? route('kondisiEksternal.update', $kondisiEksternal->id) : route('kondisiEksternal.store') }}"
                            method="post">
                            @csrf
                            @if ($kondisiEksternal)
                                @method('PUT')
                            @endif
                            <textarea name="content" id="modal-content" class="form-control">{{ $kondisiEksternal->content ?? '' }}</textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">{{ $kondisiEksternal ? 'Perbarui' : 'Buat' }}</button>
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

@extends('layouts.app')

@section('title', 'Daftar Pendahuluan')

@section('content')
    <div class="container mt-3">
        <h1 class="mb-3" style="color:goldenrod">Daftar Pendahuluan</h1>
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pendahuluan</li>
            </ol>
        </nav>
        <hr>

        <a href="{{ route('pendahuluan.create') }}" class="btn btn-success mb-3">Add</a>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Dasar Penyusunan</th>
                        <th>Tim Penyusun & Tanggung Jawabnya</th>
                        <th>Mekanisme Kerja Penyusunan</th>
                        <th>Di Buat Oleh</th>
                        <th>Di Ubah Oleh</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendahuluans as $pendahuluan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <!-- Dasar Penyusunan -->
                            <td style="white-space: pre-wrap; word-wrap: break-word;">
                                {!! nl2br(Str::limit($pendahuluan->dasar_penyusunan, 100, '...')) !!}
                                @if (strlen($pendahuluan->dasar_penyusunan) > 100)
                                    <a href="#" data-bs-toggle="modal"
                                        data-bs-target="#detailModal-{{ $pendahuluan->id }}-dasar">Read More</a>
                                @endif
                            </td>
                            <!-- Tim Penyusun -->
                            <td style="white-space: pre-wrap; word-wrap: break-word;">
                                {!! nl2br(Str::limit($pendahuluan->tim_penyusun_dan_tanggung_jawabnya, 100)) !!}
                                @if (strlen($pendahuluan->tim_penyusun_dan_tanggung_jawabnya) > 100)
                                    <a href="#" data-bs-toggle="modal"
                                        data-bs-target="#detailModal-{{ $pendahuluan->id }}-tim">Read More</a>
                                @endif
                            </td>
                            <!-- Mekanisme Kerja -->
                            <td style="white-space: pre-wrap; word-wrap: break-word;">
                                {!! nl2br(Str::limit($pendahuluan->mekanisme_kerja, 100, '...')) !!}
                                @if (strlen($pendahuluan->mekanisme_kerja) > 100)
                                    <a href="#" data-bs-toggle="modal"
                                        data-bs-target="#detailModal-{{ $pendahuluan->id }}-mekanisme">Read More</a>
                                @endif
                            </td>
                            <!-- Di Buat Oleh -->
                            <td>{{ $pendahuluan->createdBy->name ?? '-' }}<br>{{ \Carbon\Carbon::parse($pendahuluan->created_at)->translatedFormat('l, F j, Y') }}</td>
                            <!-- Di Ubah Oleh -->
                            <td>{{ $pendahuluan->updatedBy->name ?? '-' }}<br>{{ \Carbon\Carbon::parse($pendahuluan->updated_at)->translatedFormat('l, F j, Y') }}</td>
                            <!-- Action -->
                            <td>
                                <a href="{{ route('pendahuluan.edit', $pendahuluan->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('pendahuluan.destroy', $pendahuluan->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Dasar Penyusunan -->
                        <div class="modal fade" id="detailModal-{{ $pendahuluan->id }}-dasar" tabindex="-1"
                            aria-labelledby="detailModalLabel-{{ $pendahuluan->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="detailModalLabel-{{ $pendahuluan->id }}">Detail Dasar Penyusunan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        {!! $pendahuluan->dasar_penyusunan !!}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Tim Penyusun -->
                        <div class="modal fade" id="detailModal-{{ $pendahuluan->id }}-tim" tabindex="-1"
                            aria-labelledby="detailModalLabel-{{ $pendahuluan->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="detailModalLabel-{{ $pendahuluan->id }}">Detail Tim Penyusun</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        {!! $pendahuluan->tim_penyusun_dan_tanggung_jawabnya !!}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Mekanisme Kerja -->
                        <div class="modal fade" id="detailModal-{{ $pendahuluan->id }}-mekanisme" tabindex="-1"
                            aria-labelledby="detailModalLabel-{{ $pendahuluan->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="detailModalLabel-{{ $pendahuluan->id }}">Detail Mekanisme Kerja</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        {!! $pendahuluan->mekanisme_kerja !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data pendahuluan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

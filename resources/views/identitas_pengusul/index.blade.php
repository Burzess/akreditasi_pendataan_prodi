@extends('layouts.app')

@section('title', 'Identitas Pengusul')

@section('content')
    <div class="container mt-3">
        <h1 class="mb-3" style="color: goldenrod;">Identitas Pengusul</h1>

        <!-- Breadcrumb -->
        <div class="d-flex justify-content-between align-items-center">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Identitas Pengusul</li>
                </ol>
            </nav>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <hr>
        {{-- Alert Success --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Form Identitas Pengusul -->
        <form method="POST" action="{{ $identitasPengusul ? route('identitas_pengusul.update', $identitasPengusul) : route('identitas_pengusul.store') }}">
            @csrf
            @method($identitasPengusul ? 'PUT' : 'POST')
            <div class="table-responsive">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th style="width: 40%">Perguruan Tinggi</th>
                            <td><input type="text" name="perguruan_tinggi"
                                    value="{{ $identitasPengusul->perguruan_tinggi ?? '' }}" class="form-control"></td>
                        </tr>
                        <tr>
                            <th>Unit Pengelola Program Studi</th>
                            <td><input type="text" name="unit_pengelola_program_studi" value="{{ $identitasPengusul->unit_pengelola_program_studi ?? '' }}" class="form-control"></td>
                        </tr>
                        <tr>
                            <th>Jenis Program</th>
                            <td><input type="text" name="jenis_program" value="{{ $identitasPengusul->jenis_program ?? '' }}" class="form-control"></td>
                        </tr>
                        <tr>
                            <th>Nama Program Studi</th>
                            <td><input type="text" name="nama_program_studi" value="{{ $identitasPengusul->nama_program_studi ?? '' }}" class="form-control">
                            </td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>
                                <textarea name="alamat" class="form-control">{{ $identitasPengusul->alamat ?? '' }}</textarea>
                            </td>
                        </tr>
                        <tr>
                            <th>Nomor Telepon</th>
                            <td><input type="text" name="nomor_telpon" value="{{ $identitasPengusul->nomor_telpon ?? '' }}" class="form-control"></td>
                        </tr>
                        <tr>
                            <th>E-mail dan Website</th>
                            <td>
                                <input type="email" name="email" value="{{ $identitasPengusul->email ?? '' }}" class="form-control">
                                <input type="url" name="website" value="{{ $identitasPengusul->website ?? '' }}"
                                    class="form-control mt-2">
                            </td>
                        </tr>
                        <tr>
                            <th>Nomor SK Pendirian PT</th>
                            <td><input type="text" name="nomor_SK_pendirian_PT" value="{{ $identitasPengusul->nomor_SK_pendirian_PT ?? '' }}" class="form-control">
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal SK Pendirian PT</th>
                            <td><input type="date" name="tanggal_SK_pendirian_PT" value="{{ $identitasPengusul->tanggal_SK_pendirian_PT ?? '' }}" class="form-control">
                            </td>
                        </tr>
                        <tr>
                            <th>Pejabat Penandatangan</th>
                            <td><input type="text" name="pejabat_penandatangan"
                                    value="{{ $identitasPengusul->pejabat_penandatangan ?? '' }}"
                                    class="form-control"></td>
                        </tr>
                        <tr>
                            <th>Nomor SK Pembukaan PS</th>
                            <td><input type="text" name="nomor_SK_pembukaan_PS" value="{{ $identitasPengusul->nomor_SK_pembukaan_PS ?? '' }}" class="form-control">
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal SK Pembukaan PS</th>
                            <td><input type="date" name="tanggal_SK_pembukaan_PS" value="{{ $identitasPengusul->tanggal_SK_pembukaan_PS ?? '' }}" class="form-control">
                            </td>
                        </tr>
                        <tr>
                            <th>Pejabat Penandatangan</th>
                            <td><input type="text" name="pejabat_penandatangan_PS"
                                    value="{{ $identitasPengusul->pejabat_penandatangan_PS ?? '' }}"
                                    class="form-control"></td>
                        </tr>
                        <tr>
                            <th>Tahun Pertama Kali Menerima Mahasiswa</th>
                            <td><input type="text" name="tahun_pertama_kali_menerima_mahasiswa" value="{{ $identitasPengusul->tahun_pertama_kali_menerima_mahasiswa ?? '' }}" class="form-control"></td>
                        </tr>
                        <tr>
                            <th>Peringkat Terbaru</th>
                            <td><input type="text" name="peringkat_terbaru" value="{{ $identitasPengusul->peringkat_terbaru ?? '' }}" class="form-control"></td>
                        </tr>
                        <tr>
                            <th>Akreditasi PS</th>
                            <td><input type="text" name="akreditasi_PS" value="{{ $identitasPengusul->akreditasi_PS ?? '' }}" class="form-control"></td>
                        </tr>
                        <tr>
                            <th>Nomor SK BAN-PT</th>
                            <td><input type="text" name="nomor_SK_BAN_PT" value="{{ $identitasPengusul->nomor_SK_BAN_PT ?? '' }}"
                                    class="form-control"></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Tombol Simpan -->
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>

    </div>
@endsection

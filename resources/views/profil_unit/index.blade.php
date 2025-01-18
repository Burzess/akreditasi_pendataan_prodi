@extends('layouts.app')

@section('title', 'Profil Unit Pengelola Program Studi')

@section('content')
    <div class="container mt-3">
        <h1 class="mb-3" style="color: goldenrod;">Profil Unit Pengelola Program Studi</h1>

        <!-- Breadcrumb -->

        <div class="d-flex justify-content-between align-items-center">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('laporan_evaluasi_diri') }}">Laporan Evaluasi Diri</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profil Unit</li>
                </ol>
            </nav>
            <a href="{{ route('laporan_evaluasi_diri') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <hr>

        <!-- Form Sejarah Unit Pengelola Program Studi -->
        <form>
            <div class="mb-3">
                <label for="sejarah" class="form-label" style="font-weight: bold; font-size:18pt;">Sejarah Unit Pengelola
                    Program Studi</label>
                <textarea id="sejarah" class="form-control" placeholder="Masukkan sejarah unit pengelola program studi..."
                    rows="5"></textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
        <hr>

        <!-- Form Visi, Misi, Tujuan, Strategi, dan Tata Nilai -->
        <form>
            <div class="mb-3">
                <label for="visi_misi" class="form-label" style="font-weight: bold; font-size:18pt;">Visi, Misi, Tujuan,
                    Strategi, dan Tata Nilai</label>
                <textarea id="visi_misi" class="form-control" placeholder="Masukkan visi, misi, tujuan, strategi, dan tata nilai..."
                    rows="5"></textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
        <hr>

        <!-- Form Organisasi dan Tata Kerja -->
        <form>
            <div class="mb-3">
                <label for="organisasi" class="form-label" style="font-weight: bold; font-size:18pt;">Organisasi dan Tata
                    Kerja</label>
                <textarea id="organisasi" class="form-control" placeholder="Masukkan informasi organisasi dan tata kerja..."
                    rows="5"></textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
        <hr>

        <!-- Form Mahasiswa dan Lulusan -->
        <form>
            <div class="mb-3">
                <label for="mahasiswa_lulusan" class="form-label" style="font-weight: bold; font-size:18pt;">Mahasiswa dan
                    Lulusan</label>
                <textarea id="mahasiswa_lulusan" class="form-control" placeholder="Masukkan informasi mahasiswa dan lulusan..."
                    rows="5"></textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
        <hr>

        <!-- Form Dosen dan Tenaga Kependidikan -->
        <form>
            <div class="mb-3">
                <label for="dosen_tenaga" class="form-label" style="font-weight: bold; font-size:18pt;">Dosen dan Tenaga
                    Kependidikan</label>
                <textarea id="dosen_tenaga" class="form-control" placeholder="Masukkan informasi dosen dan tenaga kependidikan..."
                    rows="5"></textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
        <hr>

        <!-- Form Keuangan, Sarana, dan Prasarana -->
        <form>
            <div class="mb-3">
                <label for="keuangan_sarana" class="form-label" style="font-weight: bold; font-size:18pt;">Keuangan, Sarana,
                    dan Prasarana</label>
                <textarea id="keuangan_sarana" class="form-control" placeholder="Masukkan informasi keuangan, sarana, dan prasarana..."
                    rows="5"></textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
        <hr>

        <!-- Form Sistem Penjaminan Mutu -->
        <form>
            <div class="mb-3">
                <label for="sistem_mutu" class="form-label" style="font-weight: bold; font-size:18pt;">Sistem Penjaminan
                    Mutu</label>
                <textarea id="sistem_mutu" class="form-control" placeholder="Masukkan informasi sistem penjaminan mutu..."
                    rows="5"></textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
        <hr>

        <!-- Form Kinerja Unit Pengelola Program Studi -->
        <form>
            <div class="mb-3">
                <label for="kinerja_unit" class="form-label" style="font-weight: bold; font-size:18pt;">Kinerja Unit
                    Pengelola Program Studi</label>
                <textarea id="kinerja_unit" class="form-control"
                    placeholder="Masukkan informasi kinerja unit pengelola program studi..." rows="5"></textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
@endsection

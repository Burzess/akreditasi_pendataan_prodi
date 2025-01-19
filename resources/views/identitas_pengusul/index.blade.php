@extends('layouts.app')

@section('title', 'Identitas Pengusul')

@section('content')
    <div class="container mt-3">
        <h1 class="mb-3" style="color: goldenrod;">Identitas Pengusul</h1>

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Identitas Pengusul</li>
            </ol>
        </nav>
        <hr>

        <!-- Form Identitas Pengusul -->
        <form method="POST" action="#">
            {{-- {{ route('update.identitas') }} --}}
            @csrf
            <div class="table-responsive">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th>Perguruan Tinggi</th>
                            <td><input type="text" name="universitas"
                                    value="Institut Teknologi Adhi Tama Surabaya (ITATS)" class="form-control"></td>
                        </tr>
                        <tr>
                            <th>Unit Pengelola Program Studi</th>
                            <td><input type="text" name="unit" value="Sains dan Teknologi" class="form-control"></td>
                        </tr>
                        <tr>
                            <th>Jenis Program</th>
                            <td><input type="text" name="jenis_program" value="Sarjana (S1)" class="form-control"></td>
                        </tr>
                        <tr>
                            <th>Nama Program Studi</th>
                            <td><input type="text" name="program_studi" value="Teknik Informatika" class="form-control">
                            </td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>
                                <textarea name="alamat" class="form-control">Jl. Arief Rahman Hakim No.100, Klampis Ngasem, Kec. Sukolilo, Surabaya, Jawa Timur 60117</textarea>
                            </td>
                        </tr>
                        <tr>
                            <th>Nomor Telepon</th>
                            <td><input type="text" name="telepon" value="(031) 59911013" class="form-control"></td>
                        </tr>
                        <tr>
                            <th>E-mail dan Website</th>
                            <td>
                                <input type="email" name="email" value="itats@itats.ac.id" class="form-control">
                                <input type="url" name="website" value="https://itats.ac.id/profil-itats/"
                                    class="form-control mt-2">
                            </td>
                        </tr>
                        <tr>
                            <th>Nomor SK Pendirian PT</th>
                            <td><input type="text" name="nomor_sk_pendirian" value="81/D/O/2003" class="form-control">
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal SK Pendirian PT</th>
                            <td><input type="date" name="tanggal_sk_pendirian" value="2003-06-13" class="form-control">
                            </td>
                        </tr>
                        <tr>
                            <th>Pejabat Penandatangan</th>
                            <td><input type="text" name="pejabat_penandatangan"
                                    value="a.n. Menteri Pendidikan Nasional, Direktur Jenderal Pendidikan Tinggi"
                                    class="form-control"></td>
                        </tr>
                        <tr>
                            <th>Nomor SK Pembukaan PS</th>
                            <td><input type="text" name="nomor_sk_pembukaan" value="81/D/O/2003" class="form-control">
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal SK Pembukaan PS</th>
                            <td><input type="date" name="tanggal_sk_pembukaan" value="2003-06-13" class="form-control">
                            </td>
                        </tr>
                        <tr>
                            <th>Pejabat Penandatangan</th>
                            <td><input type="text" name="pejabat_penandatangan_ps"
                                    value="a.n. Menteri Pendidikan Nasional, Direktur Jenderal Pendidikan Tinggi"
                                    class="form-control"></td>
                        </tr>
                        <tr>
                            <th>Tahun Pertama Kali Menerima Mahasiswa</th>
                            <td><input type="text" name="tahun_pertama" value="2003" class="form-control"></td>
                        </tr>
                        <tr>
                            <th>Peringkat Terbaru</th>
                            <td><input type="text" name="peringkat" value="B (323)" class="form-control"></td>
                        </tr>
                        <tr>
                            <th>Akreditasi PS</th>
                            <td><input type="text" name="akreditasi" value="B" class="form-control"></td>
                        </tr>
                        <tr>
                            <th>Nomor SK BAN-PT</th>
                            <td><input type="text" name="nomor_sk_banpt" value="4586/SK/BAN-PT/Akred/S/XII/2017"
                                    class="form-control"></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Tombol Simpan -->
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>

        <!-- Daftar Program Studi -->
        <h3 class="mt-4" style="color: goldenrod;">Daftar Program Studi di Unit Pengelola Program Studi (UPPS)</h3>

        <!-- Tombol Tambah Program Studi -->
        {{-- <a href="#" class="btn btn-success mb-3">Tambah Program Studi</a> --}}
        {{-- {{ route('tambah.program_studi') }} --}}
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th rowspan="2">No.</th>
                        <th rowspan="2">Jenis Program</th>
                        <th rowspan="2">Nama Program Studi</th>
                        <th colspan="3" class="text-center">Akreditasi Program Studi</th>
                        <th rowspan="2">Jumlah Mahasiswa saat TS</th>
                    </tr>
                    <tr>
                        <th>Status/Peringkat</th>
                        <th>No. dan Tgl. SK</th>
                        <th>Tgl. Kadaluwarsa</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Sarjana</td>
                        <td>Teknik Sipil</td>
                        <td>B</td>
                        <td>4586/SK/BAN-PT/Akred/S/XII/2017</td>
                        <td>28/11/2022</td>
                        <td>221</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Sarjana</td>
                        <td>Teknik Informatika</td>
                        <td>B</td>
                        <td>4482/SK/BAN-PT/Akred/S/X/2017</td>
                        <td>05/12/2022</td>
                        <td>432</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Sarjana</td>
                        <td>Kimia</td>
                        <td>Baik Sekali</td>
                        <td>19330/SK/BAN-PT/Ak-PPJ/S/I/2022</td>
                        <td>02/12/2026</td>
                        <td>62</td>
                    </tr>
                    <tr>
                        <th colspan="6" class="text-center">JUMLAH</th>
                        <th>715</th>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

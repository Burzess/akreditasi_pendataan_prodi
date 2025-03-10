@extends('layouts.app')

@section('title', 'Konsep Evaluasi Diri')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-3xl font-bold mb-6 text-gray-800">Konsep Evaluasi Diri</h2>
        
        <div class="space-y-6">
            <p class="text-gray-600 leading-relaxed">
                Model evaluasi yang digunakan dalam evaluasi diri ini adalah model pencapaian sasaran atau congruency model. Model
                ini menganut proses pengukuran secara kuantitatif (kuantifikasi) dengan membandingkan prestasi yang telah dicapai
                dengan tujuan yang diinginkan. Penggunaan model ini didasarkan pada:
            </p>

            <ol class="list-decimal pl-6 space-y-2 text-gray-600">
                <li class="leading-relaxed">Penentuan tujuan yang jelas</li>
                <li class="leading-relaxed">Penetapan kebutuhan/standar minimum yang harus dipenuhi</li>
                <li class="leading-relaxed">Komponen masukan</li>
                <li class="leading-relaxed">Proses</li>
                <li class="leading-relaxed">Luaran serta capaian yang menjadi target evaluasi</li>
            </ol>

            <div class="space-y-6">
                <div>
                    <h4 class="text-xl font-semibold mb-3 text-gray-800">1. Tujuan Evaluasi Diri</h4>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Tujuan evaluasi diri adalah upaya sistematik untuk menghimpun dan mengolah data, fakta, dan informasi yang handal
                        dan sahih. Dari hasil olahan data, fakta, dan informasi akan dapat disimpulkan sebuah kenyataan. Kenyataan yang
                        diperoleh selanjutnya digunakan sebagai landasan tindakan manajemen untuk mengelola kelangsungan institusi atau
                        program. Dalam konteks akreditasi program studi, tujuan evaluasi diri adalah:
                    </p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-600">
                        <li class="leading-relaxed">Memperlihatkan pencapaian standar pendidikan tinggi yang ditetapkan perguruan tinggi oleh UPPS dan program studi
                            yang akan diakreditasi.</li>
                        <li class="leading-relaxed">Menjaga agar kinerja suatu UPPS atau program studi yang telah dicapai tetap terjaga keberlangsungannya.</li>
                        <li class="leading-relaxed">Memperoleh masukan dalam penyusunan rencana pengembangan UPPS dan program studi di masa yang akan datang.</li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xl font-semibold mb-3 text-gray-800">2. Kebutuhan/Standar Minimum yang Harus Dipenuhi</h4>
                    <p class="text-gray-600 leading-relaxed">
                        Kebutuhan/standar minimum yang harus dipenuhi merupakan kebutuhan minimum dalam wujud sumber daya, kemampuan, tata
                        aturan, peraturan, dan dukungan dari masyarakat di tempat perguruan tinggi berada. Kebutuhan tersebut harus tersedia
                        dan dipenuhi agar dapat menjamin tercapainya tiga aspek dari tujuan disusunnya evaluasi diri. Setiap komponen
                        evaluasi diri (masukan, proses, luaran, dan capaian) harus memenuhi kebutuhan minimum sebagaimana yang telah
                        ditetapkan dalam SN-DIKTI. Pemenuhan terhadap kebutuhan minimum dan keberlanjutannya ini harus ditunjukkan oleh UPPS
                        dan program studi dalam melakukan evaluasi diri.
                    </p>
                </div>

                <div>
                    <h4 class="text-xl font-semibold mb-3 text-gray-800">3. Masukan</h4>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Masukan adalah berbagai hal yang dapat dan akan digunakan dalam proses untuk mencapai tujuan yang telah ditetapkan.
                        Masukan dapat berupa:
                    </p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-600">
                        <li class="leading-relaxed">Sumber daya berwujud (tangible), seperti: mahasiswa, dosen, tenaga kependidikan, dana, sarana dan prasarana.</li>
                        <li class="leading-relaxed">Sumber daya tidak berwujud (intangible) seperti visi dan misi, kurikulum, pengetahuan, sikap, kreativitas, tata
                            nilai, dan budaya.</li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xl font-semibold mb-3 text-gray-800">4. Proses</h4>
                    <p class="text-gray-600 leading-relaxed">
                        Proses adalah usaha untuk mendayagunakan sistem, sumber daya yang tersedia dalam pelaksanaan kegiatan untuk mencapai
                        tujuan yang telah ditetapkan. Pendistribusian, pengalokasian, dan interaksi antar sumber daya merupakan bagian yang
                        tidak terpisahkan dari proses ini. Proses tersebut mencakup aspek: tatapamong, tatakelola, kepemimpinan,
                        pembelajaran, suasana akademik, penelitian, dan pengabdian kepada masyarakat.
                    </p>
                </div>

                <div>
                    <h4 class="text-xl font-semibold mb-3 text-gray-800">5. Luaran dan Capaian</h4>
                    <p class="text-gray-600 leading-relaxed">
                        Luaran adalah hasil langsung dari sebuah proses, aktivitas, kegiatan, atau pelayanan yang diukur dengan menggunakan
                        ukuran tertentu. Ukuran yang bisa digunakan antara lain: mutu dan relevansi lulusan (IPK, masa studi, masa tunggu
                        lulusan, kesesuaian mutu lulusan dengan bidang kerja), hasil penelitian, dan PkM (publikasi, hilirisasi, dan HKI).
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        Capaian adalah dampak yang ditimbulkan dari luaran terhadap para pemangku kepentingan. Capaian antara lain berupa:
                        tingkat kepuasan mahasiswa, dosen, tenaga kependidikan, lulusan dan alumni, pengguna lulusan, dan mitra, serta
                        akreditasi/sertifikasi/rekognisi nasional dan internasional.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection

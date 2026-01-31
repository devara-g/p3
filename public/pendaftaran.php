<?php include 'partials/header.php'; ?>

<!-- Page Title -->
<section class="bg-gray-200 py-12">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl font-bold text-gray-800">Pendaftaran Siswa Baru</h1>
        <p class="text-gray-600 mt-2">Tahun Ajaran 2027/2028</p>
    </div>
</section>

<!-- Alur Pendaftaran -->
<section class="py-16">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center mb-12">Alur Pendaftaran</h2>
        <div class="max-w-4xl mx-auto">
            <div class="relative">
                <!-- Garis vertikal -->
                <div class="hidden md:block absolute h-full border-l-2 border-blue-300 border-dashed" style="left: 50%; top: 0;"></div>

                <!-- Step 1 -->
                <div class="mb-8 flex justify-between items-center w-full right-timeline">
                    <div class="order-1 md:w-5/12"></div>
                    <div class="z-20 flex items-center order-1 bg-blue-500 shadow-xl w-12 h-12 rounded-full">
                        <h1 class="mx-auto font-bold text-lg text-white">1</h1>
                    </div>
                    <div class="order-1 bg-white rounded-lg shadow-xl md:w-5/12 px-6 py-4">
                        <h3 class="font-bold text-gray-800 text-xl">Buat Akun</h3>
                        <p class="text-sm leading-snug tracking-wide text-gray-600 text-opacity-100">Calon siswa membuat akun pendaftaran melalui portal online kami.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="mb-8 flex justify-between flex-row-reverse items-center w-full left-timeline">
                    <div class="order-1 md:w-5/12"></div>
                    <div class="z-20 flex items-center order-1 bg-blue-500 shadow-xl w-12 h-12 rounded-full">
                        <h1 class="mx-auto text-white font-bold text-lg">2</h1>
                    </div>
                    <div class="order-1 bg-white rounded-lg shadow-xl md:w-5/12 px-6 py-4">
                        <h3 class="font-bold text-gray-800 text-xl">Lengkapi Formulir</h3>
                        <p class="text-sm leading-snug tracking-wide text-gray-600 text-opacity-100">Isi formulir pendaftaran dengan data diri yang lengkap dan benar.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="mb-8 flex justify-between items-center w-full right-timeline">
                    <div class="order-1 md:w-5/12"></div>
                    <div class="z-20 flex items-center order-1 bg-blue-500 shadow-xl w-12 h-12 rounded-full">
                        <h1 class="mx-auto font-bold text-lg text-white">3</h1>
                    </div>
                    <div class="order-1 bg-white rounded-lg shadow-xl md:w-5/12 px-6 py-4">
                        <h3 class="font-bold text-gray-800 text-xl">Unggah Berkas</h3>
                        <p class="text-sm leading-snug tracking-wide text-gray-600 text-opacity-100">Unggah dokumen persyaratan seperti ijazah, akta kelahiran, dan lainnya.</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="mb-8 flex justify-between flex-row-reverse items-center w-full left-timeline">
                    <div class="order-1 md:w-5/12"></div>
                    <div class="z-20 flex items-center order-1 bg-blue-500 shadow-xl w-12 h-12 rounded-full">
                        <h1 class="mx-auto text-white font-bold text-lg">4</h1>
                    </div>
                    <div class="order-1 bg-white rounded-lg shadow-xl md:w-5/12 px-6 py-4">
                        <h3 class="font-bold text-gray-800 text-xl">Pengumuman Hasil</h3>
                        <p class="text-sm leading-snug tracking-wide text-gray-600 text-opacity-100">Hasil seleksi akan diumumkan sesuai jadwal melalui akun masing-masing.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Persyaratan & Jadwal -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10">
            <div>
                <h3 class="text-2xl font-bold mb-4">Persyaratan</h3>
                <ul class="list-disc list-inside space-y-2 text-gray-600">
                    <li>Lulusan SMP/MTs atau sederajat.</li>
                    <li>Fotokopi Ijazah (legalisir).</li>
                    <li>Fotokopi Akta Kelahiran & Kartu Keluarga.</li>
                    <li>Pas foto berwarna ukuran 3x4 (2 lembar).</li>
                    <li>Surat Keterangan Sehat dari dokter.</li>
                </ul>
            </div>
            <div>
                <h3 class="text-2xl font-bold mb-4">Jadwal Penting</h3>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-start"><span class="font-semibold w-40">Pendaftaran Online:</span> 1 Maret - 30 April 2027</li>
                    <li class="flex items-start"><span class="font-semibold w-40">Tes Seleksi:</span> 5 Mei 2027</li>
                    <li class="flex items-start"><span class="font-semibold w-40">Pengumuman:</span> 12 Mei 2027</li>
                    <li class="flex items-start"><span class="font-semibold w-40">Daftar Ulang:</span> 13 - 17 Mei 2027</li>
                </ul>
            </div>
        </div>
        <div class="text-center mt-12">
            <a href="#" class="bg-blue-600 text-white font-bold py-3 px-10 rounded-lg hover:bg-blue-700 transition-colors">
                Mulai Pendaftaran
            </a>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>
<?php include 'partials/header.php'; ?>

<!-- Page Title -->
<section class="bg-gray-200 py-12">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl font-bold text-gray-800">Berita & Informasi</h1>
        <p class="text-gray-600 mt-2">Ikuti perkembangan dan kegiatan terbaru dari sekolah kami.</p>
    </div>
</section>

<!-- Daftar Berita -->
<section class="py-16">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <!-- Contoh Kartu Berita 1 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col">
                <img src="https://via.placeholder.com/400x250/news1" alt="Ilustrasi Berita" class="w-full h-48 object-cover">
                <div class="p-6 flex-grow">
                    <span class="text-sm text-blue-500 bg-blue-100 py-1 px-3 rounded-full">Prestasi</span>
                    <h3 class="text-xl font-bold my-3">Siswa Nama Sekolah Raih Juara 1 Lomba Sains Nasional</h3>
                    <p class="text-gray-600 text-sm mb-4">Prestasi membanggakan kembali diukir oleh siswa kami dalam ajang bergengsi tingkat nasional...</p>
                </div>
                <div class="p-6 pt-0">
                    <a href="#" class="font-semibold text-blue-600 hover:text-blue-800">Baca Selengkapnya &rarr;</a>
                </div>
            </div>

            <!-- Contoh Kartu Berita 2 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col">
                <img src="https://via.placeholder.com/400x250/news2" alt="Ilustrasi Acara" class="w-full h-48 object-cover">
                <div class="p-6 flex-grow">
                    <span class="text-sm text-purple-500 bg-purple-100 py-1 px-3 rounded-full">Acara Sekolah</span>
                    <h3 class="text-xl font-bold my-3">Gelar Pentas Seni Tahunan: Ekspresi Tanpa Batas</h3>
                    <p class="text-gray-600 text-sm mb-4">Saksikan kreativitas tanpa batas dari siswa-siswi kami dalam acara pentas seni tahunan...</p>
                </div>
                <div class="p-6 pt-0">
                    <a href="#" class="font-semibold text-purple-600 hover:text-purple-800">Baca Selengkapnya &rarr;</a>
                </div>
            </div>

            <!-- Contoh Kartu Berita 3 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col">
                <img src="https://via.placeholder.com/400x250/news3" alt="Ilustrasi Kegiatan" class="w-full h-48 object-cover">
                <div class="p-6 flex-grow">
                    <span class="text-sm text-yellow-500 bg-yellow-100 py-1 px-3 rounded-full">Kegiatan</span>
                    <h3 class="text-xl font-bold my-3">Bakti Sosial ke Panti Asuhan: Berbagi Kasih dan Kepedulian</h3>
                    <p class="text-gray-600 text-sm mb-4">Sebagai bentuk kepedulian sosial, OSIS Nama Sekolah menyelenggarakan kegiatan bakti sosial...</p>
                </div>
                <div class="p-6 pt-0">
                    <a href="#" class="font-semibold text-yellow-600 hover:text-yellow-800">Baca Selengkapnya &rarr;</a>
                </div>
            </div>

            <!-- Contoh Kartu Berita 4 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col">
                <img src="https://via.placeholder.com/400x250/news4" alt="Ilustrasi Pengumuman" class="w-full h-48 object-cover">
                <div class="p-6 flex-grow">
                    <span class="text-sm text-red-500 bg-red-100 py-1 px-3 rounded-full">Pengumuman</span>
                    <h3 class="text-xl font-bold my-3">Jadwal Ujian Akhir Semester (UAS) Ganjil</h3>
                    <p class="text-gray-600 text-sm mb-4">Diinformasikan kepada seluruh siswa bahwa Ujian Akhir Semester akan dilaksanakan pada...</p>
                </div>
                <div class="p-6 pt-0">
                    <a href="#" class="font-semibold text-red-600 hover:text-red-800">Baca Selengkapnya &rarr;</a>
                </div>
            </div>

            <!-- Tambahkan kartu berita lain sesuai kebutuhan -->

        </div>

        <!-- Pagination -->
        <div class="mt-12 flex justify-center">
            <nav class="flex items-center space-x-2">
                <a href="#" class="px-4 py-2 text-gray-500 bg-white border rounded-lg hover:bg-gray-100">
                    &laquo;
                </a>
                <a href="#" class="px-4 py-2 text-white bg-blue-600 border border-blue-600 rounded-lg">
                    1
                </a>
                <a href="#" class="px-4 py-2 text-gray-700 bg-white border rounded-lg hover:bg-gray-100">
                    2
                </a>
                <a href="#" class="px-4 py-2 text-gray-700 bg-white border rounded-lg hover:bg-gray-100">
                    3
                </a>
                <a href="#" class="px-4 py-2 text-gray-500 bg-white border rounded-lg hover:bg-gray-100">
                    &raquo;
                </a>
            </nav>
        </div>

    </div>
</section>

<?php include 'partials/footer.php'; ?>
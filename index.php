<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nama Sekolah | Informasi Sekolah</title>
    <meta name="description" content="Website informasi resmi Nama Sekolah.">

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom CSS (jika diperlukan) -->
    <link rel="stylesheet" href="public/css/style.css">

    <!-- Favicon (ganti dengan path favicon Anda) -->
    <link rel="icon" href="public/img/favicon.ico" type="image/x-icon">

    <!-- AOS Animation CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
</head>

<body class="bg-gray-50 font-sans text-gray-800">

    <!-- ===== Header & Navigasi ===== -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <a href="index.php" class="text-2xl font-bold text-blue-600 hover:text-blue-800 transition-colors">
                    SMP PGRI 3 KOTA BOGOR
                </a>

                <!-- Navigasi Desktop -->
                <nav class="hidden md:flex space-x-8">
                    <a href="index.php" class="text-gray-600 hover:text-blue-600 transition-colors">Beranda</a>
                    <a href="public/tentang-kami.php" class="text-gray-600 hover:text-blue-600 transition-colors">Tentang Kami</a>
                    <a href="public/akademik.php" class="text-gray-600 hover:text-blue-600 transition-colors">Akademik</a>
                    <a href="public/struktur.php" class="text-gray-600 hover:text-blue-600 transition-colors">Struktur</a>
                    <a href="public/pendaftaran.php" class="text-gray-600 hover:text-blue-600 transition-colors">Pendaftaran</a>
                    <a href="public/berita.php" class="text-gray-600 hover:text-blue-600 transition-colors">Berita</a>
                    <a href="public/galeri.php" class="text-gray-600 hover:text-blue-600 transition-colors">Galeri</a>
                    <a href="public/kontak.php" class="text-gray-600 hover:text-blue-600 transition-colors">Kontak</a>
                </nav>

                <!-- Tombol Menu Mobile -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-800 hover:text-blue-600 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menu Mobile (hidden by default) -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-200">
            <a href="index.php" class="block py-2 px-6 text-sm text-gray-700 hover:bg-gray-100">Beranda</a>
            <a href="public/tentang-kami.php" class="block py-2 px-6 text-sm text-gray-700 hover:bg-gray-100">Tentang Kami</a>
            <a href="public/akademik.php" class="block py-2 px-6 text-sm text-gray-700 hover:bg-gray-100">Akademik</a>
            <a href="public/struktur.php" class="block py-2 px-6 text-sm text-gray-700 hover:bg-gray-100">Struktur</a>
            <a href="public/pendaftaran.php" class="block py-2 px-6 text-sm text-gray-700 hover:bg-gray-100">Pendaftaran</a>
            <a href="public/berita.php" class="block py-2 px-6 text-sm text-gray-700 hover:bg-gray-100">Berita</a>
            <a href="public/galeri.php" class="block py-2 px-6 text-sm text-gray-700 hover:bg-gray-100">Galeri</a>
            <a href="public/kontak.php" class="block py-2 px-6 text-sm text-gray-700 hover:bg-gray-100">Kontak</a>
        </div>
    </header>

    <!-- ===== Akhir Header ===== -->

    <!-- Konten utama halaman akan dimulai di sini -->
    <main>

        <!-- ===== Hero Section ===== -->
        <section class="relative bg-blue-600 text-white text-center py-20 px-6">
            <div class="absolute inset-0 bg-black opacity-40"></div>
            <div class="relative z-10">
                <h1 class="text-4xl md:text-5xl font-extrabold leading-tight mb-4">Membangun Generasi Unggul dan Berkarakter</h1>
                <p class="text-lg md:text-xl text-blue-200 max-w-3xl mx-auto mb-8">
                    Selamat datang di website SMP PGRI 3 Kota Bogor, tempat kami mencetak masa depan yang cerah melalui pendidikan berkualitas.
                </p>
                <a href="pendaftaran.php" class="bg-white text-blue-600 font-bold py-3 px-8 rounded-full hover:bg-blue-100 transition-transform transform hover:scale-105">
                    Daftar Sekarang
                </a>
            </div>
        </section>

        <!-- ===== Sambutan Kepala Sekolah ===== -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-6">
                <div class="flex flex-col md:flex-row items-center gap-12">
                    <div class="md:w-1/3 text-center">
                        <img src="https://via.placeholder.com/250" alt="Foto Kepala Sekolah" class="rounded-full shadow-lg mx-auto w-48 h-48 md:w-64 md:h-64 object-cover">
                        <h3 class="mt-4 text-xl font-bold">Bpk. indra robriandri M.Pd.</h3>
                        <p class="text-gray-500">Kepala Sekolah</p>
                    </div>
                    <div class="md:w-2/3">
                        <h2 class="text-3xl font-bold text-gray-800 mb-4">Sambutan Hangat</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            Assalamu'alaikum Wr. Wb.
                            <br>
                            Puji syukur kehadirat Tuhan Yang Maha Esa, yang telah memberikan kita kesempatan untuk terus berkarya di dunia pendidikan. Saya sangat bangga menyambut Anda di rumah digital kami. Website ini merupakan cerminan dari semangat, dedikasi, dan inovasi yang kami tanamkan di Nama Sekolah.
                        </p>
                        <p class="text-gray-600 leading-relaxed">
                            Kami berkomitmen untuk menyediakan lingkungan belajar yang aman, mendukung, dan menantang bagi setiap siswa. Mari bersama-sama kita wujudkan visi pendidikan yang lebih baik.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== Fitur Unggulan/Berita ===== -->
        <section class="py-16">
            <div class="container mx-auto px-6">
                <h2 class="text-3xl font-bold text-center mb-10">Informasi Terkini</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Kartu 1: Berita -->
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">
                        <img src="https://via.placeholder.com/400x250/1/DDD" alt="Ilustrasi Berita" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <span class="text-sm text-blue-500 bg-blue-100 py-1 px-3 rounded-full">Berita</span>
                            <h3 class="text-xl font-bold my-3">Siswa Nama Sekolah Raih Juara 1 Lomba Sains Nasional</h3>
                            <p class="text-gray-600 text-sm mb-4">Prestasi membanggakan kembali diukir oleh siswa kami dalam ajang bergengsi tingkat nasional...</p>
                            <a href="berita.php" class="font-semibold text-blue-600 hover:text-blue-800">Baca Selengkapnya &rarr;</a>
                        </div>
                    </div>

                    <!-- Kartu 2: Pendaftaran -->
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">
                        <img src="https://via.placeholder.com/400x250/2/DDD" alt="Ilustrasi Pendaftaran" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <span class="text-sm text-green-500 bg-green-100 py-1 px-3 rounded-full">Pendaftaran</span>
                            <h3 class="text-xl font-bold my-3">Pendaftaran Siswa Baru Tahun Ajaran 2027/2028 Dibuka</h3>
                            <p class="text-gray-600 text-sm mb-4">Jadilah bagian dari keluarga besar kami! Pendaftaran siswa baru telah resmi dibuka...</p>
                            <a href="pendaftaran.php" class="font-semibold text-green-600 hover:text-green-800">Lihat Alur Pendaftaran &rarr;</a>
                        </div>
                    </div>

                    <!-- Kartu 3: Acara -->
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">
                        <img src="https://via.placeholder.com/400x250/3/DDD" alt="Ilustrasi Acara" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <span class="text-sm text-purple-500 bg-purple-100 py-1 px-3 rounded-full">Acara</span>
                            <h3 class="text-xl font-bold my-3">Gelar Pentas Seni Tahunan: Ekspresi Tanpa Batas</h3>
                            <p class="text-gray-600 text-sm mb-4">Saksikan kreativitas tanpa batas dari siswa-siswi kami dalam acara pentas seni tahunan...</p>
                            <a href="berita.php" class="font-semibold text-purple-600 hover:text-purple-800">Lihat Detail Acara &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
    <!-- Akhir Konten Utama -->

    <!-- ===== Footer ===== -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="container mx-auto px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Kolom 1: Tentang Sekolah -->
                <div class="md:col-span-2">
                    <h3 class="text-xl font-bold mb-4">SMP PGRI 3 KOTA BOGOR</h3>
                    <p class="text-gray-400">
                        Jl. Pendidikan No. 123, Kota Ilmu, Negara Cerdas.
                    </p>
                    <p class="text-gray-400 mt-2">
                        Telepon: (021) 123-4567 | Email: info@namasekolah.sch.id
                    </p>
                </div>

                <!-- Kolom 2: Tautan Cepat -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Tautan Cepat</h3>
                    <ul class="space-y-2">
                        <li><a href="tentang-kami.php" class="text-gray-400 hover:text-white transition-colors">Visi & Misi</a></li>
                        <li><a href="akademik.php" class="text-gray-400 hover:text-white transition-colors">Program Jurusan</a></li>
                        <li><a href="pendaftaran.php" class="text-gray-400 hover:text-white transition-colors">Info Pendaftaran</a></li>
                        <li><a href="berita.php" class="text-gray-400 hover:text-white transition-colors">Berita Terbaru</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Media Sosial -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Ikuti Kami</h3>
                    <div class="flex space-x-4">
                        <!-- Ganti '#' dengan URL media sosial Anda -->
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.71v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.024.06 1.378.06 3.808s-.012 2.784-.06 3.808c-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.024.048-1.378.06-3.808.06s-2.784-.013-3.808-.06c-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.048-1.024-.06-1.378-.06-3.808s.012-2.784.06-3.808c.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 016.345 2.465c.636-.247 1.363-.416 2.427-.465C9.792 2.013 10.146 2 12.315 2zm-1.16 3.953a.75.75 0 01.75-.75h1.16a.75.75 0 01.75.75v1.16a.75.75 0 01-.75.75h-1.16a.75.75 0 01-.75-.75V5.953zm3.535 1.75a.75.75 0 00-.75.75v1.16a.75.75 0 00.75.75h1.16a.75.75 0 00.75-.75V8.453a.75.75 0 00-.75-.75h-1.16zM12 8.25a3.75 3.75 0 100 7.5 3.75 3.75 0 000-7.5z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="mt-10 border-t border-gray-700 pt-6 text-center text-gray-400 text-sm">
                <p>&copy; <script>
                        document.write(new Date().getFullYear())
                    </script> SMP PGRI 3 KOTA BOGOR. Semua Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>
    <!-- ===== Akhir Footer ===== -->

    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>

    <!-- Custom JS -->
    <script src="public/js/script.js"></script>
</body>

</html>
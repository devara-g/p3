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
    <link rel="stylesheet" href="css/style.css">

    <!-- Favicon (ganti dengan path favicon Anda) -->
    <link rel="icon" href="img/favicon.ico" type="image/x-icon">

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
                    <a href="../index.php" class="text-gray-600 hover:text-blue-600 transition-colors">Beranda</a>
                    <a href="tentang-kami.php" class="text-gray-600 hover:text-blue-600 transition-colors">Tentang Kami</a>
                    <a href="akademik.php" class="text-gray-600 hover:text-blue-600 transition-colors">Akademik</a>
                    <a href="struktur.php" class="text-gray-600 hover:text-blue-600 transition-colors">Struktur</a>
                    <a href="pendaftaran.php" class="text-gray-600 hover:text-blue-600 transition-colors">Pendaftaran</a>
                    <a href="berita.php" class="text-gray-600 hover:text-blue-600 transition-colors">Berita</a>
                    <a href="galeri.php" class="text-gray-600 hover:text-blue-600 transition-colors">Galeri</a>
                    <a href="kontak.php" class="text-gray-600 hover:text-blue-600 transition-colors">Kontak</a>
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
            <a href="tentang-kami.php" class="block py-2 px-6 text-sm text-gray-700 hover:bg-gray-100">Tentang Kami</a>
            <a href="akademik.php" class="block py-2 px-6 text-sm text-gray-700 hover:bg-gray-100">Akademik</a>
            <a href="struktur.php" class="block py-2 px-6 text-sm text-gray-700 hover:bg-gray-100">Struktur</a>
            <a href="pendaftaran.php" class="block py-2 px-6 text-sm text-gray-700 hover:bg-gray-100">Pendaftaran</a>
            <a href="berita.php" class="block py-2 px-6 text-sm text-gray-700 hover:bg-gray-100">Berita</a>
            <a href="galeri.php" class="block py-2 px-6 text-sm text-gray-700 hover:bg-gray-100">Galeri</a>
            <a href="kontak.php" class="block py-2 px-6 text-sm text-gray-700 hover:bg-gray-100">Kontak</a>
        </div>
    </header>

    <!-- ===== Akhir Header ===== -->

    <!-- Konten utama halaman akan dimulai di sini -->
    <main>
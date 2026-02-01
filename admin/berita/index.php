<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita | SMP PGRI 3 KOTA BOGOR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-[#F8FAFC]">

    <?php
    $admin_base = '../';
    include '../partials/sidebar.php';
    ?>
    <?php include '../partials/header.php'; ?>

    <main class="lg:ml-72 pt-24 lg:pt-28 px-4 sm:px-8 lg:px-12 pb-12 min-h-screen transition-all">

        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10" data-aos="fade-down">
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Kelola Berita</h1>
                <p class="text-xs md:text-base text-slate-500 mt-1">Buat, edit, dan hapus berita atau informasi terbaru sekolah.</p>
            </div>
            <a href="create.php" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 md:py-4 px-6 md:px-8 rounded-2xl shadow-lg shadow-blue-500/30 transition-all flex items-center justify-center gap-3 active:scale-95">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span class="text-sm md:text-base">Tambah Berita Baru</span>
            </a>
        </div>

        <!-- Filters & Search -->
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 mb-8 flex flex-wrap items-center justify-between gap-4" data-aos="fade-up">
            <div class="flex items-center gap-4 flex-1 min-w-[300px]">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text" class="block w-full pl-11 pr-4 py-3 bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-blue-100 rounded-xl text-slate-600 placeholder-slate-400 transition-all" placeholder="Cari judul berita...">
                </div>
                <select class="bg-slate-50 border-transparent focus:ring-2 focus:ring-blue-100 py-3 px-4 rounded-xl text-slate-600 font-medium outline-none">
                    <option>Semua Kategori</option>
                    <option>Akademik</option>
                    <option>Kegiatan</option>
                    <option>Pengumuman</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-sm text-slate-400 font-medium mr-2">Tampilkan:</span>
                <button class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg></button>
                <button class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 flex items-center justify-center hover:bg-slate-100"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg></button>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden" data-aos="fade-up" data-aos-delay="200">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-50">
                            <th class="px-8 py-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Berita & Informasi</th>
                            <th class="px-8 py-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Kategori</th>
                            <th class="px-8 py-6 text-xs font-bold text-slate-400 uppercase tracking-widest text-center">Tgl. Publikasi</th>
                            <th class="px-8 py-6 text-xs font-bold text-slate-400 uppercase tracking-widest text-center">Status</th>
                            <th class="px-8 py-6 text-xs font-bold text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 whitespace-nowrap">
                        <!-- Table Row 1 -->
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <img alt="Thumbnail" class="w-16 h-12 rounded-xl object-cover shadow-sm bg-slate-100">
                                    <div>
                                        <h4 class="font-bold text-slate-800 text-sm hover:text-blue-600 cursor-pointer transition-colors max-w-xs truncate">Penerimaan Siswa Baru Tahun Ajaran 2026/2027 Resmi Dibuka</h4>
                                        <p class="text-[10px] text-slate-400 mt-1 uppercase font-bold tracking-tighter">Oleh: Admin Sekolah</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="bg-blue-50 text-blue-600 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest">Akademik</span>
                            </td>
                            <td class="px-8 py-6 text-center text-sm text-slate-500 font-medium">
                                28 Januari 2026
                            </td>
                            <td class="px-8 py-6 text-center">
                                <span class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-600 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                                    Published
                                </span>
                            </td>
                            <td class="px-8 py-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="edit.php?id=1" class="p-2.5 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-all shadow-sm" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <a href="delete.php?id=1" class="p-2.5 bg-red-50 text-red-500 rounded-lg hover:bg-red-500 hover:text-white transition-all shadow-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus?')">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <!-- Repeat Row with different data -->
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <img src="https://via.placeholder.com/60x60" class="w-16 h-12 rounded-xl object-cover shadow-sm">
                                    <div>
                                        <h4 class="font-bold text-slate-800 text-sm hover:text-blue-600 cursor-pointer transition-colors max-w-xs truncate">Lomba Inovasi Sains Tingkat SMP se-Kota Bogor</h4>
                                        <p class="text-[10px] text-slate-400 mt-1 uppercase font-bold tracking-tighter">Oleh: Humas Sekolah</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="bg-purple-50 text-purple-600 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest">Kegiatan</span>
                            </td>
                            <td class="px-8 py-6 text-center text-sm text-slate-500 font-medium">
                                25 Januari 2026
                            </td>
                            <td class="px-8 py-6 text-center">
                                <span class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-600 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                                    Published
                                </span>
                            </td>
                            <td class="px-8 py-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="edit.php?id=2" class="p-2.5 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-all shadow-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg></a>
                                    <a href="delete.php?id=2" class="p-2.5 bg-red-50 text-red-500 rounded-lg hover:bg-red-500 hover:text-white transition-all shadow-sm" onclick="return confirm('Yakin ingin menghapus?')"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg></a>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-8 py-6 bg-slate-50/30 flex items-center justify-between border-t border-slate-50">
                <p class="text-sm text-slate-400 font-medium">Menampilkan 2 dari 48 Berita</p>
                <div class="flex gap-2">
                    <button class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-400 cursor-not-allowed"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg></button>
                    <button class="w-10 h-10 flex items-center justify-center rounded-xl bg-blue-600 text-white shadow-md shadow-blue-500/20 font-bold text-sm">1</button>
                    <button class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-600 font-bold text-sm hover:border-blue-600 hover:text-blue-600 transition-colors">2</button>
                    <button class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-600 font-bold text-sm hover:border-blue-600 hover:text-blue-600 transition-colors">3</button>
                    <button class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-600 hover:border-blue-600 hover:text-blue-600 transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg></button>
                </div>
            </div>
        </div>
    </main>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
</body>

</html>
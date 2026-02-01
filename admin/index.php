<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | SMP PGRI 3 KOTA BOGOR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>

<body class="bg-[#F8FAFC]">

    <?php include 'partials/sidebar.php'; ?>
    <?php include 'partials/header.php'; ?>

    <!-- Main Content Area -->
    <main class="lg:ml-72 pt-24 lg:pt-28 px-4 sm:px-8 lg:px-12 pb-12 min-h-screen transition-all">

        <!-- Welcome Section -->
        <div class="mb-10" data-aos="fade-down">
            <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Dashboard Overview</h1>
            <p class="text-slate-500 mt-1">Pantau performa dan konten website SMP PGRI 3 dalam satu tempat.</p>
        </div>

        <!-- Stats Cards Container -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
            <!-- Card 1 -->
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all group" data-aos="fade-up" data-aos-delay="100">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <span class="text-green-500 text-xs font-bold bg-green-50 px-3 py-1.5 rounded-full">+12%</span>
                </div>
                <h3 class="text-slate-400 font-bold text-sm uppercase tracking-wider mb-1">Berita Aktif</h3>
                <p class="text-3xl font-extrabold text-slate-800">48</p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all group" data-aos="fade-up" data-aos-delay="200">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition-all duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-slate-400 font-bold text-sm uppercase tracking-wider mb-1">Total Foto</h3>
                <p class="text-3xl font-extrabold text-slate-800">124</p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all group" data-aos="fade-up" data-aos-delay="300">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-14 h-14 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center group-hover:bg-orange-600 group-hover:text-white transition-all duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                        </svg>
                    </div>
                    <span class="text-red-500 text-xs font-bold bg-red-50 px-3 py-1.5 rounded-full">New</span>
                </div>
                <h3 class="text-slate-400 font-bold text-sm uppercase tracking-wider mb-1">Pesan Baru</h3>
                <p class="text-3xl font-extrabold text-slate-800">3</p>
            </div>

            <!-- Card 4 -->
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all group" data-aos="fade-up" data-aos-delay="400">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-slate-400 font-bold text-sm uppercase tracking-wider mb-1">Pengunjung Hari Ini</h3>
                <p class="text-3xl font-extrabold text-slate-800">892</p>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Left Column: Recent News -->
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden" data-aos="fade-right">
                    <div class="p-6 md:p-8 border-b border-slate-50 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div>
                            <h2 class="text-lg md:text-xl font-bold text-slate-800">Berita Terbaru</h2>
                            <p class="text-[10px] md:text-xs text-slate-400 font-medium">Postingan baru dalam 7 hari terakhir</p>
                        </div>
                        <a href="berita/" class="text-blue-600 text-xs md:text-sm font-bold hover:underline bg-blue-50 px-4 py-2 rounded-xl">Lihat Semua</a>
                    </div>
                    <div class="divide-y divide-slate-50">
                        <!-- News Item 1 -->
                        <div class="p-6 md:p-8 hover:bg-slate-50 transition-colors flex flex-col sm:flex-row items-start sm:items-center gap-4 md:gap-6">
                            <img alt="News Image" class="w-full sm:w-24 h-40 sm:h-20 rounded-2xl object-cover shadow-md bg-slate-100">
                            <div class="flex-1">
                                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-widest bg-blue-50 px-3 py-1 rounded-full mb-2 inline-block">Akademik</span>
                                <h4 class="font-bold text-slate-800 text-base md:text-lg leading-tight">Penerimaan Siswa Baru Tahun Ajaran 2026/2027 Resmi Dibuka</h4>
                                <p class="text-slate-400 text-[10px] md:text-sm mt-1">Diposting: 28 Jan 2026 • 248 Views</p>
                            </div>
                            <div class="flex gap-2 w-full sm:w-auto justify-end">
                                <button class="p-3 bg-slate-100 text-slate-600 rounded-xl hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- News Item 2 -->
                        <div class="p-6 md:p-8 hover:bg-slate-50 transition-colors flex flex-col sm:flex-row items-start sm:items-center gap-4 md:gap-6">
                            <img alt="News Image" class="w-full sm:w-24 h-40 sm:h-20 rounded-2xl object-cover shadow-md bg-slate-100">
                            <div class="flex-1">
                                <span class="text-[10px] font-bold text-purple-600 uppercase tracking-widest bg-purple-50 px-3 py-1 rounded-full mb-2 inline-block">Kegiatan</span>
                                <h4 class="font-bold text-slate-800 text-base md:text-lg leading-tight">Lomba Inovasi Sains Tingkat SMP se-Kota Bogor</h4>
                                <p class="text-slate-400 text-[10px] md:text-sm mt-1">Diposting: 25 Jan 2026 • 182 Views</p>
                            </div>
                            <div class="flex gap-2 w-full sm:w-auto justify-end">
                                <button class="p-3 bg-slate-100 text-slate-600 rounded-xl hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Recent Messages -->
            <div class="space-y-8">
                <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white shadow-2xl relative overflow-hidden" data-aos="fade-left">
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-8">
                            <h2 class="text-xl font-bold">Pesan Terbaru</h2>
                            <span class="bg-blue-600 text-[10px] font-bold px-3 py-1 rounded-full">New</span>
                        </div>
                        <div class="space-y-6">
                            <!-- Message 1 -->
                            <div class="flex gap-4">
                                <img alt="Profile Placeholder" class="w-10 h-10 rounded-full border border-white/20 bg-slate-800">
                                <div>
                                    <h5 class="font-bold text-sm text-white">Budi Santoso</h5>
                                    <p class="text-xs text-white/50 mb-2 truncate max-w-[150px]">Bagaimana cara daftar online...</p>
                                    <span class="text-[10px] text-blue-400 font-bold">2 Jam yang lalu</span>
                                </div>
                            </div>
                            <!-- Message 2 -->
                            <div class="flex gap-4">
                                <img alt="Profile Placeholder" class="w-10 h-10 rounded-full border border-white/20 bg-slate-800">
                                <div>
                                    <h5 class="font-bold text-sm text-white">Ani Wijaya</h5>
                                    <p class="text-xs text-white/50 mb-2 truncate max-w-[150px]">Kapan jadwal masuk semester...</p>
                                    <span class="text-[10px] text-blue-400 font-bold">5 Jam yang lalu</span>
                                </div>
                            </div>
                        </div>
                        <a href="pesan/" class="block w-full text-center mt-10 py-4 bg-white/10 rounded-2xl text-sm font-bold hover:bg-white/20 transition-all border border-white/10 uppercase tracking-widest">Lihat Semua Pesan</a>
                    </div>
                    <!-- Decoration -->
                    <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-blue-600/20 rounded-full blur-[100px]"></div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100" data-aos="fade-left" data-aos-delay="200">
                    <h2 class="text-xl font-bold text-slate-800 mb-6">Akses Cepat</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="berita/create.php" class="p-4 bg-blue-50 text-blue-600 rounded-2xl text-xs font-bold hover:bg-blue-600 hover:text-white transition-all flex flex-col items-center gap-3 border border-blue-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Buat Berita
                        </a>
                        <a href="galeri/create.php" class="p-4 bg-purple-50 text-purple-600 rounded-2xl text-xs font-bold hover:bg-purple-600 hover:text-white transition-all flex flex-col items-center gap-3 border border-purple-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Upload Foto
                        </a>
                    </div>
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
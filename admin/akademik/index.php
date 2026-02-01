<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konten Akademik | SMP PGRI 3 KOTA BOGOR</title>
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
        <div class="mb-10" data-aos="fade-down">
            <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Konten Akademik</h1>
            <p class="text-slate-500 mt-1">Kelola informasi kurikulum, mata pelajaran, dan program sekolah.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Navigation Tabs (Left) -->
            <div class="lg:col-span-3 space-y-4" data-aos="fade-right">
                <button class="w-full text-left px-8 py-5 rounded-2xl bg-blue-600 text-white font-bold shadow-lg shadow-blue-500/20 active:scale-95 transition-all">
                    Kurikulum 2013/Merdeka
                </button>
                <button class="w-full text-left px-8 py-5 rounded-2xl bg-white text-slate-600 font-bold border border-slate-100 hover:bg-slate-50 transition-all">
                    Ekstrakurikuler
                </button>
                <button class="w-full text-left px-8 py-5 rounded-2xl bg-white text-slate-600 font-bold border border-slate-100 hover:bg-slate-50 transition-all">
                    Program Unggulan
                </button>
                <button class="w-full text-left px-8 py-5 rounded-2xl bg-white text-slate-600 font-bold border border-slate-100 hover:bg-slate-50 transition-all">
                    E-Learning Info
                </button>
            </div>

            <!-- Editor Section (Right) -->
            <div class="lg:col-span-9 bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-10" data-aos="fade-left">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-xl font-bold text-slate-800">Edit Konten: Kurikulum</h2>
                    <div class="flex gap-4">
                        <button class="px-6 py-3 rounded-xl bg-slate-100 text-slate-600 font-bold hover:bg-slate-200 transition-all">Batal</button>
                        <button class="px-6 py-3 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 shadow-md shadow-blue-500/20 transition-all">Simpan Perubahan</button>
                    </div>
                </div>

                <div class="space-y-8">
                    <div>
                        <label class="block text-sm font-bold text-slate-400 uppercase tracking-widest mb-3">Judul Section</label>
                        <input type="text" value="Standar Kompetensi Lulusan & Kurikulum Merdeka" class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all font-bold text-slate-800">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-400 uppercase tracking-widest mb-3">Isi Konten (Rich Text Editor Mockup)</label>
                        <div class="w-full min-h-[400px] bg-slate-50 border-transparent rounded-[2rem] p-8 text-slate-600 leading-relaxed italic">
                            [ Area text editor akan berada di sini dengan toolbar formatting ]
                            <br><br>
                            Saat ini SMP PGRI 3 Kota Bogor telah menerapkan Kurikulum Merdeka bagi jenjang kelas VII, sementara kelas VIII dan IX masih menggunakan Kurikulum 2013 dengan penyesuaian. Fokus utama kami adalah pengembangan karakter dan kompetensi abad 21...
                        </div>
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
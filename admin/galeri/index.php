<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Foto | SMP PGRI 3 KOTA BOGOR</title>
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
                <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Galeri Foto</h1>
                <p class="text-xs md:text-base text-slate-500 mt-1">Kelola dokumentasi kegiatan dan fasilitas sekolah.</p>
            </div>
            <a href="create.php" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 md:py-4 px-6 md:px-8 rounded-2xl shadow-lg shadow-blue-500/30 transition-all flex items-center justify-center gap-3 active:scale-95">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="text-sm md:text-base">Upload Foto Baru</span>
            </a>
        </div>

        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8" data-aos="fade-up">
            <?php
            $examples = [
                ['title' => 'Gedung Sekolah Depan', 'date' => '12 Jan 2026', 'cat' => 'Fasilitas'],
                ['title' => 'Upacara Bendera Senin', 'date' => '10 Jan 2026', 'cat' => 'Kegiatan'],
                ['title' => 'Laboratorium Komputer', 'date' => '05 Jan 2026', 'cat' => 'Fasilitas'],
                ['title' => 'Kegiatan Pramuka', 'date' => '02 Jan 2026', 'cat' => 'Ekstrakurikuler'],
                ['title' => 'Rapat Orang Tua Murid', 'date' => '30 Des 2025', 'cat' => 'Kegiatan'],
                ['title' => 'Lomba Olahraga Sekolah', 'date' => '25 Des 2025', 'cat' => 'Kegiatan'],
                ['title' => 'Perpustakaan Digital', 'date' => '20 Des 2025', 'cat' => 'Fasilitas'],
                ['title' => 'Kantin Sehat 2026', 'date' => '15 Des 2025', 'cat' => 'Fasilitas'],
            ];

            foreach ($examples as $i => $ex): ?>
                <div data-aos="fade-up" data-aos-delay="<?= ($i + 1) * 50 ?>" class="group bg-white rounded-[2.5rem] overflow-hidden shadow-sm border border-slate-100 hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    <div class="relative h-56 overflow-hidden">
                        <img alt="Foto Galeri <?= ($i + 1) ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 bg-slate-100">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-6">
                            <div class="flex gap-2">
                                <a href="edit.php?id=<?= ($i + 1) ?>" class="w-10 h-10 bg-white/20 backdrop-blur-md text-white rounded-xl flex items-center justify-center hover:bg-white/40 transition-all"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg></a>
                                <a href="delete.php?id=<?= ($i + 1) ?>" class="w-10 h-10 bg-red-500/80 backdrop-blur-md text-white rounded-xl flex items-center justify-center hover:bg-red-600 transition-all" onclick="return confirm('Yakin ingin menghapus?')"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 2 0 00-1 1v3M4 7h16" />
                                    </svg></a>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <span class="text-[10px] font-bold text-blue-600 uppercase tracking-widest bg-blue-50 px-3 py-1 rounded-full mb-3 inline-block"><?= $ex['cat'] ?></span>
                        <h3 class="font-bold text-slate-800 mb-1"><?= $ex['title'] ?></h3>
                        <p class="text-[11px] text-slate-400 font-medium"><?= $ex['date'] ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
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
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Masuk | SMP PGRI 3 KOTA BOGOR</title>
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

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10" data-aos="fade-down">
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Pesan Masuk</h1>
                <p class="text-xs md:text-base text-slate-500 mt-1">Daftar pertanyaan dan pesan dari pengunjung website.</p>
            </div>
            <div class="flex gap-3">
                <button class="w-full md:w-auto bg-white text-slate-600 font-bold py-3 md:py-4 px-6 rounded-2xl border border-slate-100 shadow-sm hover:bg-slate-50 transition-all flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span class="text-sm md:text-base">Hapus Semua</span>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden" data-aos="fade-up">
            <div class="divide-y divide-slate-50">
                <?php
                $messages = [
                    ['name' => 'bigskuy momski', 'email' => 'jannah@gmail.com', 'subject' => 'Tanya Pendaftaran', 'date' => '2 Jam yang lalu', 'new' => true, 'text' => 'Halo admin, saya ingin bertanya mengenai alur pendaftaran siswa baru untuk tahun ajaran depan...'],
                    ['name' => 'bjorbun', 'email' => 'bundajannah@yahoo.com', 'subject' => 'Jadwal Semester', 'date' => '5 Jam yang lalu', 'new' => true, 'text' => 'Selamat siang, kapan jadwal pembagian raport semester ganjil ini ya? Terima kasih.'],
                    ['name' => 'resmob', 'email' => 'penjaruy55@gmail.com', 'subject' => 'Kerjasama Event', 'date' => 'Kemarin', 'new' => false, 'text' => 'Kami dari lembaga X tertarik untuk mengadakan seminar motivasi di SMP PGRI 3 Bogor...'],
                    ['name' => 'nasihuy1', 'email' => 'nasihuykorupsuy@outlook.id', 'subject' => 'Legalisir Ijazah', 'date' => '2 Hari yang lalu', 'new' => false, 'text' => 'Apakah bisa legalisir ijazah tahun 2015 di hari Sabtu?'],
                ];

                foreach ($messages as $i => $msg): ?>
                    <div class="p-8 hover:bg-slate-50 transition-all cursor-pointer group flex items-start gap-6">
                        <div class="relative">
                            <div class="w-14 h-14 rounded-2xl shadow-md bg-slate-100 flex items-center justify-center text-slate-400 text-xs font-bold px-2 text-center overflow-hidden">
                                <span alt="Avatar <?= $msg['name'] ?>"><?= $msg['name'] ?></span>
                            </div>
                            <?php if ($msg['new']): ?>
                                <span class="absolute -top-1 -right-1 w-4 h-4 bg-blue-600 border-2 border-white rounded-full"></span>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-bold text-slate-800 text-lg group-hover:text-blue-600 transition-colors"><?= $msg['name'] ?> <span class="text-xs text-slate-400 font-medium ml-2 underline"><?= $msg['email'] ?></span></h4>
                                <span class="text-xs text-slate-400 font-bold uppercase tracking-wider"><?= $msg['date'] ?></span>
                            </div>
                            <p class="text-sm font-bold text-slate-600 mb-1"><?= $msg['subject'] ?></p>
                            <p class="text-sm text-slate-500 line-clamp-1 italic">"<?= $msg['text'] ?>"</p>
                        </div>
                        <div class="flex gap-2 self-center opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="view.php?id=<?= $i + 1 ?>" class="p-3 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition-all"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                </svg></a>
                            <a href="delete.php?id=<?= $i + 1 ?>" class="p-3 bg-red-50 text-red-500 rounded-xl hover:bg-red-500 hover:text-white transition-all" onclick="return confirm('Yakin ingin menghapus?')"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <!-- Pagination Mock -->
            <div class="p-8 bg-slate-50/30 text-center border-t border-slate-50">
                <button class="text-blue-600 font-bold text-sm hover:underline">Muat Pesan Lebih Lama...</button>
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
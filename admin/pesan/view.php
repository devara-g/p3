<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesan | SMP PGRI 3 KOTA BOGOR</title>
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
    include '../partials/header.php';

    // Get ID from URL
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    // TODO: Fetch data from database
    // $pesan = getPesanById($id);

    // Contoh data
    $pesan = [
        'id' => 1,
        'nama' => 'bigskuy momski',
        'email' => 'jannah@gmail.com',
        'subject' => 'Tanya Pendaftaran',
        'pesan' => 'Halo admin, saya ingin bertanya mengenai alur pendaftaran siswa baru untuk tahun ajaran depan. Apakah ada persyaratan khusus yang harus dipenuhi? Dan kapan periode pendaftaran dibuka? Terima kasih.',
        'tanggal' => '2 Jam yang lalu',
        'dibaca' => false
    ];
    ?>

    <main class="lg:ml-72 pt-24 lg:pt-28 px-4 sm:px-8 lg:px-12 pb-12 min-h-screen transition-all">

        <!-- Header Section -->
        <div class="mb-10" data-aos="fade-down">
            <div class="flex items-center gap-3 mb-2">
                <a href="index.php" class="text-slate-400 hover:text-blue-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Detail Pesan</h1>
            </div>
            <p class="text-slate-500 mt-1">Lihat dan balas pesan dari pengunjung.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Message Detail -->
            <div class="lg:col-span-8" data-aos="fade-right">
                <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-10">
                    <!-- Sender Info -->
                    <div class="flex items-start gap-6 pb-8 border-b border-slate-100">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-xl font-bold shadow-lg">
                            <?= strtoupper(substr($pesan['nama'], 0, 1)) ?>
                        </div>
                        <div class="flex-1">
                            <h2 class="text-xl font-bold text-slate-800"><?= $pesan['nama'] ?></h2>
                            <p class="text-slate-500 text-sm"><?= $pesan['email'] ?></p>
                            <p class="text-slate-400 text-xs mt-2 uppercase tracking-wider font-bold"><?= $pesan['tanggal'] ?></p>
                        </div>
                        <div class="flex gap-2">
                            <a href="delete.php?id=<?= $id ?>" class="p-3 bg-red-50 text-red-500 rounded-xl hover:bg-red-500 hover:text-white transition-all" onclick="return confirm('Yakin ingin menghapus pesan ini?')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Subject -->
                    <div class="py-6 border-b border-slate-100">
                        <h3 class="text-lg font-bold text-slate-800"><?= $pesan['subject'] ?></h3>
                    </div>

                    <!-- Message Content -->
                    <div class="py-8">
                        <p class="text-slate-600 leading-relaxed whitespace-pre-line"><?= $pesan['pesan'] ?></p>
                    </div>
                </div>
            </div>

            <!-- Reply Form -->
            <div class="lg:col-span-4" data-aos="fade-left">
                <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-8 sticky top-28">
                    <h3 class="text-lg font-bold text-slate-800 mb-6">Balas Pesan</h3>
                    <form action="" method="POST">
                        <input type="hidden" name="pesan_id" value="<?= $id ?>">
                        <input type="hidden" name="email_to" value="<?= $pesan['email'] ?>">

                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Subject Balasan</label>
                                <input type="text" name="subject" value="Re: <?= $pesan['subject'] ?>" class="w-full px-4 py-3 bg-slate-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all text-sm text-slate-800 font-medium">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Pesan Balasan</label>
                                <textarea name="balasan" rows="8" required class="w-full px-4 py-3 bg-slate-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all text-sm text-slate-600 resize-none" placeholder="Tulis balasan..."></textarea>
                            </div>

                            <button type="submit" class="w-full py-4 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                </svg>
                                Kirim Balasan
                            </button>
                        </div>
                    </form>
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
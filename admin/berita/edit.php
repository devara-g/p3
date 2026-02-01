<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita | SMP PGRI 3 KOTA BOGOR</title>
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
    // $berita = getBeritaById($id);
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
                <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Edit Berita</h1>
            </div>
            <p class="text-slate-500 mt-1">Ubah artikel atau informasi yang sudah ada.</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-10" data-aos="fade-up">
            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $id ?>">

                <div class="space-y-8">
                    <!-- Judul -->
                    <div>
                        <label class="block text-sm font-bold text-slate-400 uppercase tracking-widest mb-3">Judul Berita</label>
                        <input type="text" name="judul" required value="" class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all font-bold text-slate-800" placeholder="Masukkan judul berita...">
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="block text-sm font-bold text-slate-400 uppercase tracking-widest mb-3">Kategori</label>
                        <select name="kategori" required class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all font-medium text-slate-600">
                            <option value="">Pilih Kategori</option>
                            <option value="akademik">Akademik</option>
                            <option value="kegiatan">Kegiatan</option>
                            <option value="pengumuman">Pengumuman</option>
                        </select>
                    </div>

                    <!-- Current Thumbnail -->
                    <div>
                        <label class="block text-sm font-bold text-slate-400 uppercase tracking-widest mb-3">Thumbnail Saat Ini</label>
                        <div class="flex items-center gap-6">
                            <img src="" alt="Current thumbnail" class="w-32 h-24 object-cover rounded-2xl bg-slate-100">
                            <div class="flex-1">
                                <input type="file" name="thumbnail" accept="image/*" class="hidden" id="thumbnail-input">
                                <label for="thumbnail-input" class="inline-flex items-center gap-2 px-6 py-3 bg-slate-100 text-slate-600 font-bold rounded-xl cursor-pointer hover:bg-slate-200 transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    Ganti Thumbnail
                                </label>
                                <p class="text-slate-400 text-sm mt-2">Kosongkan jika tidak ingin mengubah</p>
                            </div>
                        </div>
                    </div>

                    <!-- Konten -->
                    <div>
                        <label class="block text-sm font-bold text-slate-400 uppercase tracking-widest mb-3">Isi Berita</label>
                        <textarea name="konten" rows="10" required class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all text-slate-600 resize-none" placeholder="Tulis isi berita di sini..."></textarea>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-bold text-slate-400 uppercase tracking-widest mb-3">Status</label>
                        <div class="flex gap-4">
                            <label class="flex items-center gap-3 px-6 py-4 bg-slate-50 rounded-2xl cursor-pointer hover:bg-slate-100 transition-colors">
                                <input type="radio" name="status" value="draft" class="w-4 h-4 text-blue-600">
                                <span class="font-medium text-slate-600">Draft</span>
                            </label>
                            <label class="flex items-center gap-3 px-6 py-4 bg-slate-50 rounded-2xl cursor-pointer hover:bg-slate-100 transition-colors">
                                <input type="radio" name="status" value="published" checked class="w-4 h-4 text-blue-600">
                                <span class="font-medium text-slate-600">Published</span>
                            </label>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end gap-4 pt-6 border-t border-slate-100">
                        <a href="index.php" class="px-8 py-4 rounded-2xl bg-slate-100 text-slate-600 font-bold hover:bg-slate-200 transition-all">Batal</a>
                        <button type="submit" class="px-8 py-4 rounded-2xl bg-blue-600 text-white font-bold hover:bg-blue-700 shadow-lg shadow-blue-500/20 transition-all">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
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
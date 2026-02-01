<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Foto Baru | SMP PGRI 3 KOTA BOGOR</title>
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
            <div class="flex items-center gap-3 mb-2">
                <a href="index.php" class="text-slate-400 hover:text-blue-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Upload Foto Baru</h1>
            </div>
            <p class="text-slate-500 mt-1">Tambahkan dokumentasi foto ke galeri sekolah.</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-10" data-aos="fade-up">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="space-y-8">
                    <!-- Judul -->
                    <div>
                        <label class="block text-sm font-bold text-slate-400 uppercase tracking-widest mb-3">Judul Foto</label>
                        <input type="text" name="judul" required class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all font-bold text-slate-800" placeholder="Masukkan judul foto...">
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="block text-sm font-bold text-slate-400 uppercase tracking-widest mb-3">Kategori</label>
                        <select name="kategori" required class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all font-medium text-slate-600">
                            <option value="">Pilih Kategori</option>
                            <option value="fasilitas">Fasilitas</option>
                            <option value="kegiatan">Kegiatan</option>
                            <option value="ekstrakurikuler">Ekstrakurikuler</option>
                        </select>
                    </div>

                    <!-- Upload Foto -->
                    <div>
                        <label class="block text-sm font-bold text-slate-400 uppercase tracking-widest mb-3">File Foto</label>
                        <div class="border-2 border-dashed border-slate-200 rounded-2xl p-12 text-center hover:border-blue-400 transition-colors" id="dropzone">
                            <input type="file" name="foto" accept="image/*" required class="hidden" id="foto-input">
                            <label for="foto-input" class="cursor-pointer">
                                <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="text-slate-600 font-bold text-lg">Drag & drop foto di sini</p>
                                <p class="text-slate-500 mt-2">atau klik untuk memilih file</p>
                                <p class="text-slate-400 text-sm mt-4">PNG, JPG, atau WEBP (Maks. 5MB)</p>
                            </label>
                        </div>
                        <div id="preview-container" class="mt-4 hidden">
                            <img id="preview-image" src="" alt="Preview" class="max-w-xs rounded-2xl shadow-lg">
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label class="block text-sm font-bold text-slate-400 uppercase tracking-widest mb-3">Deskripsi (Opsional)</label>
                        <textarea name="deskripsi" rows="4" class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-blue-100 transition-all text-slate-600 resize-none" placeholder="Tambahkan deskripsi foto..."></textarea>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end gap-4 pt-6 border-t border-slate-100">
                        <a href="index.php" class="px-8 py-4 rounded-2xl bg-slate-100 text-slate-600 font-bold hover:bg-slate-200 transition-all">Batal</a>
                        <button type="submit" class="px-8 py-4 rounded-2xl bg-blue-600 text-white font-bold hover:bg-blue-700 shadow-lg shadow-blue-500/20 transition-all">Upload Foto</button>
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

        // Preview image before upload
        document.getElementById('foto-input').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview-image').src = e.target.result;
                    document.getElementById('preview-container').classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>

</html>
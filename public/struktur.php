<?php include 'partials/header.php'; ?>

<!-- Page Title -->
<section class="bg-gray-200 py-12">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl font-bold text-gray-800">Struktur & Tenaga Pendidik</h1>
        <p class="text-gray-600 mt-2">Mengenal pilar-pilar penggerak SMP PGRI 3 Kota Bogor.</p>
    </div>
</section>

<!-- Struktur Organisasi -->
<section class="py-16">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center mb-12">Struktur Organisasi Sekolah</h2>

        <!-- Kepala Sekolah -->
        <div class="flex justify-center mb-12">
            <div class="text-center w-full max-w-sm bg-white rounded-lg shadow-lg overflow-hidden transform hover:-translate-y-2 transition-all duration-300 border-t-4 border-blue-600">
                <div class="relative overflow-hidden h-72">
                    <img src="https://via.placeholder.com/400x500/1/DDD?text=Kepala+Sekolah" alt="Kepala Sekolah" class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-800">Bpk. Indra Robriandri M.Pd.</h3>
                    <p class="text-blue-600 font-semibold mb-2">Kepala Sekolah</p>
                    <p class="text-gray-500 text-sm">"Memimpin dengan hati, mendidik dengan keteladanan."</p>
                </div>
            </div>
        </div>

        <!-- Wakil Kepala Sekolah & Staff Inti -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
            <!-- Waka Kurikulum -->
            <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition-shadow">
                <div class="w-24 h-24 mx-auto mb-4 rounded-full overflow-hidden bg-gray-200">
                    <img src="https://via.placeholder.com/150?text=Kurikulum" alt="Waka Kurikulum" class="w-full h-full object-cover">
                </div>
                <h4 class="font-bold text-lg">Nama Waka 1</h4>
                <p class="text-blue-500 text-sm">Wakil Kepala Sekolah<br>Bidang Kurikulum</p>
            </div>

            <!-- Waka Kesiswaan -->
            <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition-shadow">
                <div class="w-24 h-24 mx-auto mb-4 rounded-full overflow-hidden bg-gray-200">
                    <img src="https://via.placeholder.com/150?text=Kesiswaan" alt="Waka Kesiswaan" class="w-full h-full object-cover">
                </div>
                <h4 class="font-bold text-lg">Nama Waka 2</h4>
                <p class="text-blue-500 text-sm">Wakil Kepala Sekolah<br>Bidang Kesiswaan</p>
            </div>

            <!-- Waka Sarpras -->
            <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition-shadow">
                <div class="w-24 h-24 mx-auto mb-4 rounded-full overflow-hidden bg-gray-200">
                    <img src="https://via.placeholder.com/150?text=Sarpras" alt="Waka Sarpras" class="w-full h-full object-cover">
                </div>
                <h4 class="font-bold text-lg">Nama Waka 3</h4>
                <p class="text-blue-500 text-sm">Wakil Kepala Sekolah<br>Bidang Sarana Prasarana</p>
            </div>

            <!-- Waka Humas -->
            <div class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition-shadow">
                <div class="w-24 h-24 mx-auto mb-4 rounded-full overflow-hidden bg-gray-200">
                    <img src="https://via.placeholder.com/150?text=Humas" alt="Waka Humas" class="w-full h-full object-cover">
                </div>
                <h4 class="font-bold text-lg">Nama Waka 4</h4>
                <p class="text-blue-500 text-sm">Wakil Kepala Sekolah<br>Bidang Humas</p>
            </div>
        </div>
    </div>
</section>

<!-- Struktur Kesiswaan & OSIS -->
<section class="py-16 bg-blue-50">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center mb-12">Struktur Kesiswaan</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center max-w-5xl mx-auto">
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-yellow-500">
                <h3 class="font-bold text-xl mb-1">Pembina OSIS</h3>
                <p class="text-gray-600">Bpk. Nama Pembina</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-green-500">
                <h3 class="font-bold text-xl mb-1">Koordinator Ekstrakurikuler</h3>
                <p class="text-gray-600">Ibu. Nama Koordinator</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-red-500">
                <h3 class="font-bold text-xl mb-1">Guru Bimbingan Konseling</h3>
                <p class="text-gray-600">Tim BK</p>
            </div>
        </div>
    </div>
</section>

<!-- Daftar Guru -->
<section class="py-16">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center mb-12">Dewan Guru</h2>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <!-- Looping Card Guru (Contoh 8 Guru) -->
            <?php
            $teachers = [
                ['name' => 'Nama Guru 1', 'subject' => 'Matematika'],
                ['name' => 'Nama Guru 2', 'subject' => 'Bahasa Indonesia'],
                ['name' => 'Nama Guru 3', 'subject' => 'IPA'],
                ['name' => 'Nama Guru 4', 'subject' => 'IPS'],
                ['name' => 'Nama Guru 5', 'subject' => 'Bahasa Inggris'],
                ['name' => 'Nama Guru 6', 'subject' => 'PJOK'],
                ['name' => 'Nama Guru 7', 'subject' => 'Seni Budaya'],
                ['name' => 'Nama Guru 8', 'subject' => 'PKN'],
            ];

            foreach ($teachers as $index => $teacher):
            ?>
                <div class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow group">
                    <div class="h-48 overflow-hidden bg-gray-100">
                        <img src="https://via.placeholder.com/300x400?text=Guru+<?= $index + 1 ?>" alt="<?= $teacher['name'] ?>" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="p-4 text-center">
                        <h4 class="font-bold text-gray-800"><?= $teacher['name'] ?></h4>
                        <p class="text-sm text-gray-500">Guru <?= $teacher['subject'] ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>
<?php include 'partials/header.php'; ?>

<!-- Page Title -->
<section class="bg-gray-200 py-12">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl font-bold text-gray-800">Galeri Kegiatan</h1>
        <p class="text-gray-600 mt-2">Momen-momen berharga yang terekam di sekolah kami.</p>
    </div>
</section>

<!-- Galeri Foto -->
<section class="py-16">
    <div class="container mx-auto px-6">
        <!-- Filter Album -->
        <div class="flex flex-wrap justify-center gap-2 md:gap-4 mb-10" id="gallery-filter">
            <button class="filter-btn active bg-blue-600 text-white py-2 px-5 rounded-full text-sm font-semibold transition-all" data-filter="semua">Semua</button>
            <button class="filter-btn bg-white text-gray-600 py-2 px-5 rounded-full text-sm font-semibold hover:bg-gray-200 transition-all" data-filter="akademik">Akademik</button>
            <button class="filter-btn bg-white text-gray-600 py-2 px-5 rounded-full text-sm font-semibold hover:bg-gray-200 transition-all" data-filter="ekstrakurikuler">Ekstrakurikuler</button>
            <button class="filter-btn bg-white text-gray-600 py-2 px-5 rounded-full text-sm font-semibold hover:bg-gray-200 transition-all" data-filter="acara">Acara</button>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" id="gallery-grid">
            <!-- Foto 1: Akademik -->
            <div class="gallery-item group relative overflow-hidden rounded-lg shadow-lg" data-category="akademik">
                <img class="h-auto max-w-full rounded-lg transform group-hover:scale-110 transition-transform duration-300" src="https://via.placeholder.com/500x500/1" alt="Kegiatan 1">
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-end p-4">
                    <p class="text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">Juara Lomba Cerdas Cermat</p>
                </div>
            </div>
            <!-- Foto 2: Ekstrakurikuler -->
            <div class="gallery-item group relative overflow-hidden rounded-lg shadow-lg" data-category="ekstrakurikuler">
                <img class="h-auto max-w-full rounded-lg transform group-hover:scale-110 transition-transform duration-300" src="https://via.placeholder.com/500x500/2" alt="Kegiatan 2">
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-end p-4">
                    <p class="text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">Pentas Seni Tari Tradisional</p>
                </div>
            </div>
            <!-- Foto 3: Ekstrakurikuler -->
            <div class="gallery-item group relative overflow-hidden rounded-lg shadow-lg" data-category="ekstrakurikuler">
                <img class="h-auto max-w-full rounded-lg transform group-hover:scale-110 transition-transform duration-300" src="https://via.placeholder.com/500x500/3" alt="Kegiatan 3">
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-end p-4">
                    <p class="text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">Pertandingan Futsal Antar Kelas</p>
                </div>
            </div>
            <!-- Foto 4: Ekstrakurikuler -->
            <div class="gallery-item group relative overflow-hidden rounded-lg shadow-lg" data-category="ekstrakurikuler">
                <img class="h-auto max-w-full rounded-lg transform group-hover:scale-110 transition-transform duration-300" src="https://via.placeholder.com/500x500/4" alt="Kegiatan 4">
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-end p-4">
                    <p class="text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">Kegiatan Pramuka di Alam Terbuka</p>
                </div>
            </div>
            <!-- Foto 5: Akademik -->
            <div class="gallery-item group relative overflow-hidden rounded-lg shadow-lg" data-category="akademik">
                <img class="h-auto max-w-full rounded-lg transform group-hover:scale-110 transition-transform duration-300" src="https://via.placeholder.com/500x500/5" alt="Kegiatan 5">
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-end p-4">
                    <p class="text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">Praktikum di Laboratorium Komputer</p>
                </div>
            </div>
            <!-- Foto 6: Acara -->
            <div class="gallery-item group relative overflow-hidden rounded-lg shadow-lg" data-category="acara">
                <img class="h-auto max-w-full rounded-lg transform group-hover:scale-110 transition-transform duration-300" src="https://via.placeholder.com/500x500/6" alt="Kegiatan 6">
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-end p-4">
                    <p class="text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">Upacara Bendera Hari Kemerdekaan</p>
                </div>
            </div>
            <!-- Foto 7: Acara -->
            <div class="gallery-item group relative overflow-hidden rounded-lg shadow-lg" data-category="acara">
                <img class="h-auto max-w-full rounded-lg transform group-hover:scale-110 transition-transform duration-300" src="https://via.placeholder.com/500x500/7" alt="Kegiatan 7">
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-end p-4">
                    <p class="text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">Wisuda Angkatan 2026</p>
                </div>
            </div>
            <!-- Foto 8: Akademik -->
            <div class="gallery-item group relative overflow-hidden rounded-lg shadow-lg" data-category="akademik">
                <img class="h-auto max-w-full rounded-lg transform group-hover:scale-110 transition-transform duration-300" src="https://via.placeholder.com/500x500/8" alt="Kegiatan 8">
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-end p-4">
                    <p class="text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">Kunjungan Industri ke Perusahaan Teknologi</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Filter Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const galleryItems = document.querySelectorAll('.gallery-item');

        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons
                filterButtons.forEach(btn => {
                    btn.classList.remove('active', 'bg-blue-600', 'text-white');
                    btn.classList.add('bg-white', 'text-gray-600');
                });

                // Add active class to clicked button
                this.classList.add('active', 'bg-blue-600', 'text-white');
                this.classList.remove('bg-white', 'text-gray-600');

                // Get filter value
                const filterValue = this.getAttribute('data-filter');

                // Filter gallery items with animation
                galleryItems.forEach(item => {
                    const category = item.getAttribute('data-category');

                    if (filterValue === 'semua' || category === filterValue) {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.8)';
                        item.style.display = 'block';

                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'scale(1)';
                        }, 50);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.8)';

                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });

        // Add transition styles to gallery items
        galleryItems.forEach(item => {
            item.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
        });
    });
</script>

<?php include 'partials/footer.php'; ?>
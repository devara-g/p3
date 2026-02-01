<?php

/**
 * Sidebar Navigation
 * 
 * PENTING: Definisikan $admin_base SEBELUM include file ini
 * - Untuk file di admin/ root: $admin_base = '';
 * - Untuk file di subfolder (berita/, galeri/, dll): $admin_base = '../';
 */

// Default base path jika belum didefinisikan
if (!isset($admin_base)) {
    $admin_base = '';
}

// Detect current folder untuk active link
$current_uri = $_SERVER['REQUEST_URI'];
$current_folder = '';

if (strpos($current_uri, '/berita') !== false) {
    $current_folder = 'berita';
} elseif (strpos($current_uri, '/akademik') !== false) {
    $current_folder = 'akademik';
} elseif (strpos($current_uri, '/galeri') !== false) {
    $current_folder = 'galeri';
} elseif (strpos($current_uri, '/pesan') !== false) {
    $current_folder = 'pesan';
} else {
    $current_folder = 'dashboard';
}
?>
<aside id="sidebar" class="fixed left-0 top-0 h-screen w-72 bg-slate-900 text-slate-300 transition-all duration-300 z-50 transform -translate-x-full lg:translate-x-0">
    <!-- Sidebar Header -->
    <div class="h-20 flex items-center px-8 bg-slate-950/50 border-b border-slate-800 relative">
        <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center mr-3 shadow-lg shadow-blue-500/20">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
        </div>
        <div>
            <span class="text-white font-bold text-lg block leading-tight">AdminPanel</span>
            <span class="text-slate-500 text-xs font-medium">SMP PGRI 3 BGR</span>
        </div>

        <!-- Close button mobile -->
        <button id="close-sidebar" class="lg:hidden absolute right-4 text-slate-400 hover:text-white transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>


    <!-- Navigation Menu -->
    <nav class="p-6 space-y-2">
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-4 mb-4">Main Menu</p>

        <a href="<?= $admin_base ?>index.php" class="flex items-center px-4 py-3 rounded-xl transition-all hover:bg-slate-800 hover:text-white group <?= ($current_folder == 'dashboard') ? 'active-link' : '' ?>">
            <svg class="w-5 h-5 mr-4 transition-colors group-hover:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="font-medium">Dashboard</span>
        </a>

        <a href="<?= $admin_base ?>berita/" class="flex items-center px-4 py-3 rounded-xl transition-all hover:bg-slate-800 hover:text-white group <?= ($current_folder == 'berita') ? 'active-link' : '' ?>">
            <svg class="w-5 h-5 mr-4 transition-colors group-hover:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 2v4a2 2 0 002 2h4" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12h10m-10 4h10" />
            </svg>
            <span class="font-medium">Kelola Berita</span>
        </a>

        <a href="<?= $admin_base ?>akademik/" class="flex items-center px-4 py-3 rounded-xl transition-all hover:bg-slate-800 hover:text-white group <?= ($current_folder == 'akademik') ? 'active-link' : '' ?>">
            <svg class="w-5 h-5 mr-4 transition-colors group-hover:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <span class="font-medium">Akademik</span>
        </a>

        <a href="<?= $admin_base ?>galeri/" class="flex items-center px-4 py-3 rounded-xl transition-all hover:bg-slate-800 hover:text-white group <?= ($current_folder == 'galeri') ? 'active-link' : '' ?>">
            <svg class="w-5 h-5 mr-4 transition-colors group-hover:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="font-medium">Galeri Foto</span>
        </a>

        <a href="<?= $admin_base ?>pesan/" class="flex items-center px-4 py-3 rounded-xl transition-all hover:bg-slate-800 hover:text-white group <?= ($current_folder == 'pesan') ? 'active-link' : '' ?>">
            <svg class="w-5 h-5 mr-4 transition-colors group-hover:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0l-8 5-8-5" />
            </svg>
            <span class="font-medium">Pesan Masuk</span>
            <span class="ml-auto bg-blue-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">3</span>
        </a>

        <div class="pt-10">
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-4 mb-4">Lainnya</p>
            <a href="<?= $admin_base ?>login.php" class="flex items-center px-4 py-3 rounded-xl transition-all hover:bg-red-500/10 hover:text-red-500 group">
                <svg class="w-5 h-5 mr-4 transition-colors group-hover:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span class="font-medium">Logout</span>
            </a>
        </div>
    </nav>
</aside>

<!-- Sidebar Backdrop (Mobile only) -->
<div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 hidden lg:hidden"></div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        const hamburger = document.getElementById('hamburger-menu');
        const closeBtn = document.getElementById('close-sidebar');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden');
        }

        if (hamburger) hamburger.addEventListener('click', toggleSidebar);
        if (closeBtn) closeBtn.addEventListener('click', toggleSidebar);
        if (backdrop) backdrop.addEventListener('click', toggleSidebar);
    });
</script>

<style>
    .active-link {
        background: rgba(37, 99, 235, 0.1) !important;
        color: white !important;
        border-right: 4px solid #2563eb;
        position: relative;
    }

    .active-link::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 4px;
        background: #2563eb;
        border-radius: 0 4px 4px 0;
    }

    .active-link svg {
        color: #60a5fa !important;
    }
</style>
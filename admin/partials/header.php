<header class="fixed top-0 right-0 left-0 lg:left-72 h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 z-40 transition-all duration-300 shadow-sm">
    <div class="h-full flex items-center justify-between px-6 lg:px-8">
        <div class="flex items-center gap-4">
            <!-- Hamburger Menu Button -->
            <button id="hamburger-menu" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl transition-all">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>

            <!-- Dashboard Title (Hidden on small mobile) -->
            <div class="hidden sm:block">
                <h2 class="text-lg lg:text-xl font-bold text-slate-800 leading-tight">Admin Dashboard</h2>
                <p class="text-[10px] lg:text-xs text-slate-500 font-medium"><?= date('l, d F Y') ?></p>
            </div>
        </div>

        <!-- Right Side Icons -->
        <div class="flex items-center space-x-3 lg:space-x-6">
            <!-- Search (Hidden on mobile) -->
            <button class="hidden md:block text-slate-400 hover:text-slate-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>


            <!-- Notifications -->
            <div class="relative">
                <button class="text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </button>
                <div class="absolute top-0 right-0 w-2.5 h-2.5 bg-red-500 border-2 border-white rounded-full"></div>
            </div>

            <!-- Profile Divider -->
            <div class="h-8 w-px bg-slate-200"></div>

            <!-- Profile Info -->
            <div class="flex items-center group cursor-pointer">
                <div class="text-right mr-3">
                    <span class="block text-sm font-bold text-slate-800 group-hover:text-blue-600 transition-colors">Administrator</span>
                    <span class="block text-[10px] text-slate-500 font-bold uppercase tracking-tighter">Super Admin</span>
                </div>
                <div class="w-10 h-10 rounded-full border-2 border-white shadow-md overflow-hidden ring-2 ring-slate-100 group-hover:ring-blue-100 transition-all">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=2563eb&color=fff" alt="Profile" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </div>
</header>
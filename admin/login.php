<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | SMP PGRI 3 KOTA BOGOR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            margin: 0;
        }

        .login-card {
            background: white;
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.05);
            border-radius: 1.5rem;
            width: 100%;
            max-width: 420px;
            border: 1px solid #f1f5f9;
            transition: all 0.3s ease;
        }

        .brand-gradient {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        }

        .input-solid {
            background-color: #f8fafc;
            border: 2px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        .input-solid:focus {
            background-color: #fff;
            border-color: #3b82f6;
            outline: none;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .btn-elegant {
            background-color: #1e293b;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-elegant:hover {
            background-color: #0f172a;
            transform: translateY(-1px);
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.3);
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            .login-card {
                margin: 1.5rem;
                padding: 2rem;
            }
        }
    </style>
</head>

<body class="bg-[#F8FAFC] flex flex-col items-center justify-center min-h-screen p-6 sm:p-8">

    <div class="w-full flex flex-col items-center" data-aos="fade-up" data-aos-duration="800">
        <!-- Logo Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-[1.2rem] mb-4 shadow-xl shadow-blue-500/20">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Login Administrator</h1>
            <p class="text-slate-500 text-sm mt-1">Sistem Informasi SMP PGRI 3 Kota Bogor</p>
        </div>

        <!-- Stable Login Card -->
        <div class="login-card p-8 sm:p-10">
            <form action="index.php" method="GET" class="space-y-6">
                <div>
                    <label class="block text-slate-800 text-[11px] font-bold uppercase tracking-widest mb-2.5 ml-1">Username / Email</label>
                    <input type="text" placeholder="Masukkan ID Anda" class="input-solid w-full px-5 py-4 rounded-xl text-slate-900 placeholder-slate-300 text-sm font-medium">
                </div>

                <div>
                    <label class="block text-slate-800 text-[11px] font-bold uppercase tracking-widest mb-2.5 ml-1">Kata Sandi</label>
                    <div class="relative">
                        <input type="password" placeholder="••••••••" class="input-solid w-full px-5 py-4 rounded-xl text-slate-900 placeholder-slate-300 text-sm font-medium italic">
                    </div>
                </div>

                <div class="flex items-center justify-between text-[11px] font-bold px-1">
                    <label class="flex items-center text-slate-400 hover:text-slate-800 cursor-pointer transition-colors">
                        <input type="checkbox" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 mr-2">
                        INGAT SAYA
                    </label>
                    <a href="#" class="text-blue-600 hover:text-blue-700 transition-colors">LUPA PASSWORD?</a>
                </div>

                <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white py-4 rounded-xl font-bold text-sm shadow-xl shadow-slate-200 active:scale-[0.98] transition-all">
                    LOG IN KE PANEL
                </button>
            </form>

            <div class="mt-8 pt-8 border-t border-slate-100 text-center">
                <a href="../index.php" class="text-slate-400 hover:text-slate-800 transition-colors text-xs font-bold flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Beranda Utama
                </a>
            </div>
        </div>

        <!-- Footer Info -->
        <p class="text-center text-slate-400 text-[10px] font-bold mt-8 uppercase tracking-widest">
            &copy; 2026 SMP PGRI 3 KOTA BOGOR. All Rights Reserved.
        </p>
    </div>

    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true
        });
    </script>
</body>

</html>
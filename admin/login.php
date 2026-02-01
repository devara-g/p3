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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            overflow: hidden;
        }

        .glass {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        }

        .input-glass {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            transition: all 0.3s ease;
        }

        .input-glass:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.5);
            outline: none;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
        }

        .btn-premium {
            background: linear-gradient(90deg, #00d2ff 0%, #3a7bd5 100%);
            transition: all 0.3s ease;
        }

        .btn-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 210, 255, 0.4);
        }

        .blob {
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            filter: blur(80px);
            z-index: -1;
            animation: move 20s infinite alternate;
        }

        @keyframes move {
            from {
                transform: translate(-10%, -10%);
            }

            to {
                transform: translate(10%, 10%);
            }
        }
    </style>
</head>

<body class="flex items-center justify-center relative">

    <!-- Animated Background Blobs -->
    <div class="blob top-0 left-0"></div>
    <div class="blob bottom-0 right-0" style="animation-delay: -10s;"></div>

    <div class="container mx-auto px-4 flex justify-center items-center h-full">
        <div class="glass w-full max-w-md p-10 rounded-3xl" data-aos="zoom-in" data-aos-duration="1000">
            <!-- Logo Section -->
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 rounded-2xl mb-4 backdrop-blur-md border border-white/30">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-white tracking-tight">Admin Portal</h1>
                <p class="text-white/70 mt-2">SMP PGRI 3 KOTA BOGOR</p>
            </div>

            <!-- Login Form -->
            <form action="index.php" method="GET" class="space-y-6">
                <div>
                    <label class="block text-white/90 text-sm font-medium mb-2 ml-1">Username / Email</label>
                    <input type="text" placeholder="Masukkan username" class="input-glass w-full px-5 py-4 rounded-2xl text-white placeholder-white/40 focus:ring-2 focus:ring-white/20">
                </div>
                <div>
                    <label class="block text-white/90 text-sm font-medium mb-2 ml-1">Password</label>
                    <input type="password" placeholder="Masukkan password" class="input-glass w-full px-5 py-4 rounded-2xl text-white placeholder-white/40 focus:ring-2 focus:ring-white/20">
                </div>

                <div class="flex items-center justify-between text-sm text-white/80 px-1">
                    <label class="flex items-center">
                        <input type="checkbox" class="rounded bg-white/10 border-white/20 mr-2">
                        Ingat saya
                    </label>
                    <a href="#" class="hover:text-white transition-colors">Lupa password?</a>
                </div>

                <button type="submit" class="btn-premium w-full py-4 rounded-2xl text-white font-bold text-lg shadow-lg hover:opacity-90 transition-all">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-10 text-center">
                <a href="../index.php" class="text-white/60 hover:text-white transition-colors text-sm flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Website
                </a>
            </div>
        </div>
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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Panel Manajemen Portofolio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('build/assets/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        dark: { DEFAULT: '#090d16', card: '#0f172a', subtle: '#1e293b' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-dark text-slate-300 font-sans antialiased min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Ambient Lights -->
    <div class="fixed top-0 left-1/4 -z-10 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="fixed bottom-0 right-1/4 -z-10 w-96 h-96 bg-sky-500/15 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md">
        <!-- Brand Header -->
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center space-x-2.5 text-2xl font-extrabold text-white tracking-tight">
                <span class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 to-sky-400 flex items-center justify-center text-white shadow-lg">R</span>
                <span>Revaliano<span class="text-sky-400">.admin</span></span>
            </a>
            <p class="text-sm text-slate-400 mt-2">Panel Manajemen Portofolio • Laravel Sanctum</p>
        </div>

        <!-- Login Card -->
        <div class="bg-slate-900/80 backdrop-blur-xl border border-slate-800 rounded-3xl p-7 sm:p-8 shadow-2xl">
            <div class="mb-6">
                <h1 class="text-xl font-bold text-white">Masuk ke Dashboard Admin</h1>
                <p class="text-xs text-slate-400 mt-1">Gunakan akun admin terdaftar untuk mengelola proyek, keahlian, dan pesan masuk.</p>
            </div>

            <!-- Alert Error Global -->
            <div id="login-alert" class="hidden mb-5 bg-rose-500/10 border border-rose-500/40 text-rose-300 px-4 py-3 rounded-xl text-xs font-medium flex items-start gap-2.5">
                <svg class="w-4 h-4 text-rose-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                <span id="login-alert-text">Email atau kata sandi salah.</span>
            </div>

            <form id="login-form" novalidate class="space-y-5">
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Email Admin</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        autocomplete="email"
                        class="w-full bg-slate-950/80 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm"
                        placeholder="admin@portfolio.test"
                    >
                    <p id="error-email" class="hidden text-xs text-rose-400 mt-1.5 font-medium"></p>
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Kata Sandi</label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            class="w-full bg-slate-950/80 border border-slate-700 rounded-xl px-4 py-3 pr-11 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm"
                            placeholder="••••••••"
                        >
                        <button type="button" id="toggle-password" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white p-1" aria-label="Tampilkan kata sandi">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                    </div>
                    <p id="error-password" class="hidden text-xs text-rose-400 mt-1.5 font-medium"></p>
                </div>

                <button
                    type="submit"
                    id="login-submit-btn"
                    class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3.5 px-6 rounded-xl shadow-[0_0_20px_rgba(37,99,235,0.4)] hover:shadow-[0_0_25px_rgba(56,189,248,0.5)] transition-all flex items-center justify-center gap-2"
                >
                    <svg id="login-spinner" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span id="login-btn-text">Masuk ke Dashboard</span>
                </button>
            </form>

            <!-- Info Kredensial Seeder untuk Pengujian Praktikum -->
            <div class="mt-6 pt-5 border-t border-slate-800/80 flex items-center justify-between gap-3 text-xs">
                <div class="text-slate-400">
                    <p class="font-semibold text-slate-300">Akun Seeder Default:</p>
                    <p class="font-mono text-[11px] text-sky-400 mt-0.5">admin@portfolio.test / password123</p>
                </div>
                <button type="button" id="fill-demo-btn" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-sky-300 border border-slate-700 font-semibold transition-colors flex-shrink-0">
                    Isi Otomatis
                </button>
            </div>
        </div>

        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-xs text-slate-400 hover:text-sky-400 transition-colors inline-flex items-center gap-1.5">
                &larr; Kembali ke Halaman Portofolio Publik
            </a>
        </div>
    </div>

    <script defer src="{{ asset('js/admin-auth.js') }}"></script>
</body>
</html>

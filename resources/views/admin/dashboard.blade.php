<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Manajemen Portofolio</title>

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
<body class="bg-dark text-slate-300 font-sans antialiased min-h-screen relative">

    <!-- Auth Verification Overlay (mencegah konten tampil sebelum token diverifikasi) -->
    <div id="auth-loading-screen" class="fixed inset-0 z-[100] bg-dark flex flex-col items-center justify-center gap-3">
        <div class="w-10 h-10 rounded-full border-4 border-slate-800 border-t-sky-400 animate-spin"></div>
        <p class="text-xs font-semibold text-slate-400">Memverifikasi token autentikasi Sanctum...</p>
    </div>

    <!-- Top Navigation Bar -->
    <header class="sticky top-0 z-40 bg-slate-950/90 backdrop-blur-xl border-b border-slate-800/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-blue-600 to-sky-400 flex items-center justify-center text-white font-extrabold shadow-md">R</span>
                <div>
                    <h1 class="text-sm sm:text-base font-extrabold text-white leading-tight">Dashboard Admin Portofolio</h1>
                    <p class="text-[11px] text-sky-400 font-mono">Laravel Sanctum Token Auth</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden sm:block text-right pr-2 border-r border-slate-800">
                    <p id="admin-user-name" class="text-xs font-bold text-white">Admin</p>
                    <p id="admin-user-email" class="text-[11px] text-slate-400">-</p>
                </div>
                <a href="{{ route('home') }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-xs font-semibold text-slate-300 hover:text-white border border-slate-800 transition-colors">
                    Lihat Portofolio
                </a>
                <button type="button" id="logout-btn" class="px-3.5 py-2 rounded-xl bg-rose-500/10 hover:bg-rose-600 text-rose-400 hover:text-white border border-rose-500/30 text-xs font-bold transition-all">
                    Logout
                </button>
            </div>
        </div>
    </header>

    <!-- Main Dashboard Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        <!-- Summary Stat Cards -->
        <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Proyek</p>
                    <p id="count-projects" class="text-3xl font-extrabold text-white mt-1">0</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-500/10 border border-blue-500/20 text-blue-400 flex items-center justify-center text-xl">📁</div>
            </div>
            <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Keahlian</p>
                    <p id="count-skills" class="text-3xl font-extrabold text-sky-400 mt-1">0</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-sky-500/10 border border-sky-500/20 text-sky-400 flex items-center justify-center text-xl">⚡</div>
            </div>
            <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pesan Masuk</p>
                    <div class="flex items-baseline gap-2 mt-1">
                        <p id="count-messages" class="text-3xl font-extrabold text-emerald-400">0</p>
                        <span id="count-unread" class="text-[11px] font-semibold text-amber-400">0 belum dibaca</span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl">✉️</div>
            </div>
        </section>

        <!-- Section Navigation Tabs -->
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-800 pb-4">
            <div class="flex flex-wrap gap-2">
                <button type="button" data-admin-tab="projects" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-blue-600 text-white shadow-lg transition-all">
                    Kelola Proyek
                </button>
                <button type="button" data-admin-tab="skills" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold bg-slate-900 text-slate-400 hover:text-white border border-slate-800 transition-all">
                    Kelola Keahlian (Skills)
                </button>
                <button type="button" data-admin-tab="messages" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold bg-slate-900 text-slate-400 hover:text-white border border-slate-800 transition-all">
                    Pesan Masuk
                </button>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" id="btn-add-project" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs sm:text-sm font-bold shadow-lg transition-all inline-flex items-center gap-1.5">
                    <span>+ Tambah Proyek</span>
                </button>
                <button type="button" id="btn-add-skill" class="hidden px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs sm:text-sm font-bold shadow-lg transition-all inline-flex items-center gap-1.5">
                    <span>+ Tambah Keahlian</span>
                </button>
            </div>
        </div>

        <!-- PANEL 1: TABEL KELOLA PROYEK -->
        <section id="panel-projects" class="bg-slate-900/70 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 bg-slate-950/60 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-3.5 px-5">Proyek</th>
                            <th class="py-3.5 px-5">Tech Stack (Pivot)</th>
                            <th class="py-3.5 px-5">Status</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="admin-projects-tbody" class="divide-y divide-slate-800/70 text-sm">
                        <tr>
                            <td colspan="4" class="py-10 text-center text-slate-500 text-xs">Memuat data proyek...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- PANEL 2: TABEL KELOLA KEAHLIAN -->
        <section id="panel-skills" class="hidden bg-slate-900/70 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 bg-slate-950/60 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-3.5 px-5">Nama Keahlian</th>
                            <th class="py-3.5 px-5">Kategori</th>
                            <th class="py-3.5 px-5">Tingkat / Level</th>
                            <th class="py-3.5 px-5">Icon Key</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="admin-skills-tbody" class="divide-y divide-slate-800/70 text-sm">
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-500 text-xs">Memuat data keahlian...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- PANEL 3: TABEL PESAN MASUK -->
        <section id="panel-messages" class="hidden bg-slate-900/70 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 bg-slate-950/60 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-3.5 px-5">Pengirim</th>
                            <th class="py-3.5 px-5">Subjek & Isi Pesan</th>
                            <th class="py-3.5 px-5">Status</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="admin-messages-tbody" class="divide-y divide-slate-800/70 text-sm">
                        <tr>
                            <td colspan="4" class="py-10 text-center text-slate-500 text-xs">Memuat pesan masuk...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <!-- MODAL FORM TAMBAH / EDIT PROYEK -->
    <div id="project-form-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-slate-900 border border-slate-700 rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-800">
                <h2 id="project-modal-title" class="text-xl font-extrabold text-white">Tambah Proyek Baru</h2>
                <button type="button" data-close-modal="project-form-modal" class="w-8 h-8 rounded-full bg-slate-800 text-slate-400 hover:text-white flex items-center justify-center">&times;</button>
            </div>

            <form id="project-form" novalidate class="space-y-4">
                <input type="hidden" id="project-id">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="project-title" class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Judul Proyek <span class="text-rose-400">*</span></label>
                        <input type="text" id="project-title" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Sistem Informasi Kampus">
                        <p id="error-project-title" class="hidden text-xs text-rose-400 mt-1"></p>
                    </div>
                    <div>
                        <label for="project-slug" class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Slug URL <span class="text-rose-400">*</span></label>
                        <input type="text" id="project-slug" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white font-mono focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="sistem-informasi-kampus">
                        <p id="error-project-slug" class="hidden text-xs text-rose-400 mt-1"></p>
                    </div>
                </div>

                <div>
                    <label for="project-summary" class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Ringkasan Singkat</label>
                    <input type="text" id="project-summary" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Ringkasan 1 kalimat tentang proyek">
                    <p id="error-project-summary" class="hidden text-xs text-rose-400 mt-1"></p>
                </div>

                <div>
                    <label for="project-description" class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Deskripsi Lengkap <span class="text-rose-400">*</span></label>
                    <textarea id="project-description" rows="3" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Jelaskan fitur utama, arsitektur, dan peran Anda..."></textarea>
                    <p id="error-project-description" class="hidden text-xs text-rose-400 mt-1"></p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="project-thumbnail_url" class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">URL Thumbnail</label>
                        <input type="url" id="project-thumbnail_url" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="https://...">
                        <p id="error-project-thumbnail_url" class="hidden text-xs text-rose-400 mt-1"></p>
                    </div>
                    <div>
                        <label for="project-demo_url" class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">URL Live Demo</label>
                        <input type="url" id="project-demo_url" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="https://...">
                        <p id="error-project-demo_url" class="hidden text-xs text-rose-400 mt-1"></p>
                    </div>
                    <div>
                        <label for="project-github_url" class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">URL GitHub</label>
                        <input type="url" id="project-github_url" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="https://github.com/...">
                        <p id="error-project-github_url" class="hidden text-xs text-rose-400 mt-1"></p>
                    </div>
                </div>

                <!-- Pilihan Relasi Skills (Many-to-Many Pivot) -->
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-2">Keahlian / Tech Stack yang Digunakan</label>
                    <div id="project-skills-checkboxes" class="grid grid-cols-2 sm:grid-cols-3 gap-2 p-3 rounded-xl bg-slate-950 border border-slate-800 max-h-40 overflow-y-auto">
                        <!-- Diisi dinamis via JS -->
                    </div>
                </div>

                <label class="flex items-center gap-2.5 cursor-pointer pt-1">
                    <input type="checkbox" id="project-is_featured" class="w-4 h-4 rounded border-slate-700 bg-slate-950 text-blue-600 focus:ring-blue-500">
                    <span class="text-xs font-semibold text-slate-300">Tandai sebagai Proyek Unggulan (Featured)</span>
                </label>

                <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
                    <button type="button" data-close-modal="project-form-modal" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-300">Batal</button>
                    <button type="submit" id="project-save-btn" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-xs font-bold text-white shadow-lg">Simpan Proyek</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL FORM TAMBAH / EDIT SKILL -->
    <div id="skill-form-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-slate-900 border border-slate-700 rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl relative">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-800">
                <h2 id="skill-modal-title" class="text-xl font-extrabold text-white">Tambah Keahlian Baru</h2>
                <button type="button" data-close-modal="skill-form-modal" class="w-8 h-8 rounded-full bg-slate-800 text-slate-400 hover:text-white flex items-center justify-center">&times;</button>
            </div>

            <form id="skill-form" novalidate class="space-y-4">
                <input type="hidden" id="skill-id">

                <div>
                    <label for="skill-name" class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Nama Keahlian <span class="text-rose-400">*</span></label>
                    <input type="text" id="skill-name" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Contoh: Laravel / Docker">
                    <p id="error-skill-name" class="hidden text-xs text-rose-400 mt-1"></p>
                </div>

                <div>
                    <label for="skill-category" class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Kategori <span class="text-rose-400">*</span></label>
                    <select id="skill-category" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="Frontend">Frontend</option>
                        <option value="Backend">Backend</option>
                        <option value="Tools">Tools</option>
                        <option value="Database">Database</option>
                        <option value="Mobile">Mobile</option>
                        <option value="Other">Other</option>
                    </select>
                    <p id="error-skill-category" class="hidden text-xs text-rose-400 mt-1"></p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="skill-level" class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Level</label>
                        <select id="skill-level" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="Beginner">Beginner</option>
                            <option value="Intermediate">Intermediate</option>
                            <option value="Advanced" selected>Advanced</option>
                            <option value="Expert">Expert</option>
                        </select>
                    </div>
                    <div>
                        <label for="skill-icon" class="block text-xs font-semibold uppercase text-slate-400 mb-1.5">Icon Key</label>
                        <input type="text" id="skill-icon" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white font-mono focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="laravel">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
                    <button type="button" data-close-modal="skill-form-modal" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-300">Batal</button>
                    <button type="submit" id="skill-save-btn" class="px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-xs font-bold text-white shadow-lg">Simpan Keahlian</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL KONFIRMASI HAPUS AMAN -->
    <div id="delete-confirm-modal" class="hidden fixed inset-0 z-[60] bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-slate-900 border border-rose-500/40 rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl text-center">
            <div class="w-14 h-14 rounded-full bg-rose-500/15 text-rose-400 flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </div>
            <h3 class="text-lg font-extrabold text-white mb-2">Konfirmasi Penghapusan</h3>
            <p id="delete-confirm-message" class="text-xs sm:text-sm text-slate-400 mb-6 leading-relaxed">
                Apakah Anda yakin ingin menghapus item ini? Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="flex justify-center gap-3">
                <button type="button" data-close-modal="delete-confirm-modal" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-300">Batal</button>
                <button type="button" id="confirm-delete-btn" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-xs font-bold text-white shadow-lg">Ya, Hapus Permanen</button>
            </div>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="admin-toast-container" class="fixed top-20 right-4 sm:right-6 z-[80] flex flex-col gap-3 pointer-events-none"></div>

    <script defer src="{{ asset('js/admin-dashboard.js') }}"></script>
</body>
</html>

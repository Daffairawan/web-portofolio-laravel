<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revaliano Daffa Irawan | Full-Stack Developer & UI/UX Designer</title>
    <meta name="description" content="Portofolio Revaliano Daffa Irawan - Mahasiswa Informatika Universitas Teknokrat Indonesia, Full-Stack Developer dan UI/UX Designer modern.">
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">
    
    <!-- Compiled Tailwind CSS & JS via Vite Build (FE-3 Milestone) -->
    <link rel="stylesheet" href="{{ asset('build/assets/style.css') }}">
    <script defer src="{{ asset('build/assets/app.js') }}"></script>
    
    <!-- Tailwind CSS (CDN Fallback & Custom Config) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        dark: {
                            DEFAULT: '#090d16',
                            card: '#0f172a',
                            subtle: '#1e293b',
                            border: '#334155',
                        },
                        primary: {
                            DEFAULT: '#2563eb', // Modern Blue
                            hover: '#1d4ed8',
                            light: '#3b82f6',
                        },
                        secondary: {
                            DEFAULT: '#38bdf8', // Sky / Cyan Blue
                            hover: '#0284c7',
                            light: '#7dd3fc',
                        },
                        accent: {
                            DEFAULT: '#60a5fa', // Soft Blue
                            hover: '#3b82f6',
                        }
                    },
                    animation: {
                        'typing': 'typing 3s steps(30, end) forwards, blink .75s step-end infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float': 'float 5s ease-in-out infinite',
                        'spin-slow': 'spin 15s linear infinite',
                    },
                    keyframes: {
                        typing: {
                            '0%': { width: '0' },
                            '100%': { width: '100%' }
                        },
                        blink: {
                            '0%, 100%': { borderColor: 'transparent' },
                            '50%': { borderColor: '#38bdf8' }
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' },
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Ambient Background Grid Pattern */
        .bg-grid-pattern {
            background-size: 40px 40px;
            background-image: 
                linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        }

        .typing-wrapper {
            display: inline-block;
            overflow: hidden;
            white-space: nowrap;
            border-right: 3px solid #38bdf8;
            animation: typing 3.5s steps(32, end) forwards, blink .8s step-end infinite;
        }

        /* Glassmorphism Classes */
        .glass-card {
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .glass-card:hover {
            border-color: rgba(56, 189, 248, 0.35);
            box-shadow: 0 10px 30px -10px rgba(37, 99, 235, 0.25);
        }

        /* Scroll Reveal Effect */
        .scroll-reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.7s cubic-bezier(0.16, 1, 0.3, 1), transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .scroll-reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body 
    class="bg-dark text-slate-300 font-sans antialiased overflow-x-hidden selection:bg-primary selection:text-white min-h-screen relative"
    x-data="{ 
        scrolled: false, 
        scrollProgress: 0,
        mobileMenuOpen: false, 
        activeCategory: 'all',
        projectModal: false,
        activeProject: null,
        copiedToast: false,
        openFaq: null,
        openProjectDetail(p) {
            this.activeProject = p;
            this.projectModal = true;
        },
        copyEmail(text) {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text);
            } else {
                const ta = document.createElement('textarea');
                ta.value = text;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
            }
            this.copiedToast = true;
            setTimeout(() => this.copiedToast = false, 3000);
        }
    }" 
    @open-project-modal.window="openProjectDetail($event.detail)"
    @scroll.window="
        scrolled = (window.pageYOffset > 40);
        let winScroll = window.pageYOffset || document.documentElement.scrollTop;
        let height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        scrollProgress = height > 0 ? Math.min(100, Math.max(0, Math.round((winScroll / height) * 100))) : 0;
    "
>

    <!-- Scroll Progress Indicator Bar -->
    <div 
        class="fixed top-0 left-0 h-1 bg-gradient-to-r from-blue-600 via-sky-400 to-indigo-500 z-[100] transition-all duration-100 ease-out pointer-events-none" 
        :style="`width: ${scrollProgress}%`"
    ></div>

    <!-- Background Ambient Lights (Blue & White Harmony) -->
    <div class="fixed top-0 left-1/4 -z-10 w-96 h-96 bg-blue-600/15 rounded-full blur-3xl pointer-events-none animate-pulse-slow"></div>
    <div class="fixed top-1/3 right-10 -z-10 w-96 h-96 bg-sky-500/15 rounded-full blur-3xl pointer-events-none animate-pulse-slow"></div>
    <div class="fixed bottom-10 left-10 -z-10 w-96 h-96 bg-blue-400/10 rounded-full blur-3xl pointer-events-none animate-pulse-slow"></div>

    <!-- HEADER & NAVBAR (SEMANTIC HTML5) -->
    <header role="banner" class="w-full">
        <nav 
            :class="scrolled ? 'bg-dark/90 backdrop-blur-xl border-b border-slate-800/80 shadow-2xl py-3' : 'bg-transparent py-5'" 
            class="fixed w-full z-50 transition-all duration-300 top-0"
        >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <a href="#home" class="group flex items-center space-x-2 text-xl sm:text-2xl font-bold tracking-tight text-white">
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-blue-600 to-sky-400 flex items-center justify-center text-white font-extrabold text-lg shadow-md group-hover:scale-105 transition-transform">
                        R
                    </span>
                    <span>Revaliano<span class="text-sky-400 group-hover:text-white transition-colors">.dev</span></span>
                </a>

                <!-- Desktop Nav Links -->
                <div class="hidden lg:flex items-center space-x-1 bg-slate-900/60 border border-slate-800/80 px-4 py-1.5 rounded-full backdrop-blur-md">
                    <a href="#home" class="text-slate-300 hover:text-sky-400 transition-colors px-3 py-1.5 text-sm font-medium rounded-full hover:bg-slate-800/60">Beranda</a>
                    <a href="#about" class="text-slate-300 hover:text-sky-400 transition-colors px-3 py-1.5 text-sm font-medium rounded-full hover:bg-slate-800/60">Tentang</a>
                    <a href="#services" class="text-slate-300 hover:text-sky-400 transition-colors px-3 py-1.5 text-sm font-medium rounded-full hover:bg-slate-800/60">Layanan</a>
                    <a href="#experience" class="text-slate-300 hover:text-sky-400 transition-colors px-3 py-1.5 text-sm font-medium rounded-full hover:bg-slate-800/60">Pengalaman</a>
                    <a href="#portfolio" class="text-slate-300 hover:text-sky-400 transition-colors px-3 py-1.5 text-sm font-medium rounded-full hover:bg-slate-800/60">Portofolio</a>
                    <a href="#certificates" class="text-slate-300 hover:text-sky-400 transition-colors px-3 py-1.5 text-sm font-medium rounded-full hover:bg-slate-800/60">Sertifikat</a>
                    <a href="#faq" class="text-slate-300 hover:text-sky-400 transition-colors px-3 py-1.5 text-sm font-medium rounded-full hover:bg-slate-800/60">FAQ</a>
                    <a href="#contact" class="text-slate-300 hover:text-sky-400 transition-colors px-3 py-1.5 text-sm font-medium rounded-full hover:bg-slate-800/60">Kontak</a>
                </div>

                <!-- Right Action Button -->
                <div class="hidden sm:flex items-center space-x-3">
                    <a href="#contact" class="inline-flex items-center text-sm font-semibold text-white bg-blue-600 hover:bg-blue-500 px-5 py-2.5 rounded-full shadow-[0_0_20px_rgba(37,99,235,0.35)] hover:shadow-[0_0_25px_rgba(56,189,248,0.55)] transition-all transform hover:-translate-y-0.5">
                        <span>Hubungi Saya</span>
                        <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="flex lg:hidden">
                    <button 
                        @click="mobileMenuOpen = !mobileMenuOpen" 
                        type="button" 
                        class="p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-slate-300 hover:text-white focus:outline-none"
                        aria-label="Toggle Navigation"
                    >
                        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu Drawer -->
        <div 
            x-show="mobileMenuOpen" 
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-4"
            class="lg:hidden px-4 pt-3 pb-6 bg-slate-950/95 backdrop-blur-2xl border-b border-slate-800 space-y-2 mt-2 shadow-2xl"
        >
            <a @click="mobileMenuOpen = false" href="#home" class="block px-4 py-2.5 rounded-lg text-slate-200 hover:bg-slate-800 hover:text-sky-400 font-medium">Beranda</a>
            <a @click="mobileMenuOpen = false" href="#about" class="block px-4 py-2.5 rounded-lg text-slate-200 hover:bg-slate-800 hover:text-sky-400 font-medium">Tentang</a>
            <a @click="mobileMenuOpen = false" href="#services" class="block px-4 py-2.5 rounded-lg text-slate-200 hover:bg-slate-800 hover:text-sky-400 font-medium">Layanan</a>
            <a @click="mobileMenuOpen = false" href="#experience" class="block px-4 py-2.5 rounded-lg text-slate-200 hover:bg-slate-800 hover:text-sky-400 font-medium">Pengalaman</a>
            <a @click="mobileMenuOpen = false" href="#portfolio" class="block px-4 py-2.5 rounded-lg text-slate-200 hover:bg-slate-800 hover:text-sky-400 font-medium">Portofolio</a>
            <a @click="mobileMenuOpen = false" href="#certificates" class="block px-4 py-2.5 rounded-lg text-slate-200 hover:bg-slate-800 hover:text-sky-400 font-medium">Sertifikat</a>
            <a @click="mobileMenuOpen = false" href="#faq" class="block px-4 py-2.5 rounded-lg text-slate-200 hover:bg-slate-800 hover:text-sky-400 font-medium">FAQ</a>
            <a @click="mobileMenuOpen = false" href="#contact" class="block px-4 py-2.5 rounded-lg text-slate-200 hover:bg-slate-800 hover:text-sky-400 font-medium">Kontak</a>
            <div class="pt-2">
                <a @click="mobileMenuOpen = false" href="#contact" class="block text-center w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-2.5 rounded-lg shadow-lg">
                    Hubungi Saya
                </a>
            </div>
        </div>
    </nav>
    </header>

    <!-- MAIN CONTENT (SEMANTIC HTML5) -->
    <main id="main-content" role="main">

    <!-- HERO SECTION -->
    <section id="home" class="relative min-h-screen flex items-center justify-center pt-24 pb-16 bg-grid-pattern overflow-hidden">
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col-reverse lg:flex-row items-center justify-between gap-10 lg:gap-12">
            
            <!-- Left Text Content -->
            <div class="w-full lg:w-[60%] text-center lg:text-left">
                
                <!-- Availability Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-slate-900/90 border border-slate-700/80 text-xs sm:text-sm font-medium text-slate-300 mb-6 shadow-sm">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sky-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-sky-500"></span>
                    </span>
                    <span>Tersedia untuk Proyek Web, UI/UX & Kolaborasi</span>
                </div>

                <h2 class="text-sky-400 font-semibold tracking-wider uppercase text-sm sm:text-base mb-2">
                    Halo Semua, Saya
                </h2>
                
                <!-- Main Name Heading -->
                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold text-white tracking-tight mb-4 leading-tight">
                    Revaliano Daffa <span class="bg-gradient-to-r from-blue-400 via-sky-300 to-white bg-clip-text text-transparent">Irawan</span>
                </h1>

                <!-- Dynamic Role Typing Subtitle -->
                <div class="text-lg sm:text-2xl font-light text-slate-300 mb-6 min-h-[40px] flex items-center justify-center lg:justify-start">
                    <span>Fokus:</span>&nbsp;
                    <span data-profile-headline class="typing-wrapper text-sky-400 font-bold">Full-Stack Developer & UI/UX Designer</span>
                </div>

                <p data-profile-bio class="text-slate-400 text-base sm:text-lg mb-8 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    Mahasiswa S1 Informatika <strong class="text-white">Universitas Teknokrat Indonesia</strong>. Berdedikasi merancang antarmuka web modern dengan performa tinggi, animasi halus, dan arsitektur kode terstruktur.
                </p>

                <!-- Action CTA Buttons -->
                <div class="flex flex-wrap justify-center lg:justify-start items-center gap-3 sm:gap-3.5 mb-10">
                    <a href="#portfolio" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 px-5 sm:px-6 rounded-full shadow-[0_0_20px_rgba(37,99,235,0.4)] hover:shadow-[0_0_25px_rgba(56,189,248,0.5)] transition-all transform hover:-translate-y-1 flex items-center justify-center text-sm sm:text-base">
                        <span>Jelajahi Portofolio</span>
                        <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </a>
                    <a 
                        href="{{ asset('cv/CV-Revaliano-Daffa-Irawan.pdf') }}" 
                        download="CV-Revaliano-Daffa-Irawan.pdf" 
                        target="_blank" 
                        class="group relative inline-flex items-center justify-center py-3 px-5 sm:px-6 rounded-full font-bold text-white bg-slate-900/90 border border-sky-400/50 hover:border-sky-400 hover:bg-sky-500/10 shadow-[0_0_20px_rgba(56,189,248,0.2)] hover:shadow-[0_0_25px_rgba(56,189,248,0.4)] transition-all transform hover:-translate-y-1 text-sm sm:text-base"
                    >
                        <svg class="w-4 h-4 mr-2 text-sky-400 group-hover:translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        <span>Unduh CV</span>
                    </a>
                    <a href="#contact" class="glass-card hover:bg-slate-800 text-white font-semibold py-3 px-5 sm:px-6 rounded-full transition-all transform hover:-translate-y-1 flex items-center justify-center text-sm sm:text-base">
                        <span>Hubungi Saya</span>
                    </a>
                </div>

                <!-- Social Proof & Quick Tech Pills -->
                <div class="pt-4 border-t border-slate-800/70 flex flex-wrap items-center justify-center lg:justify-start gap-3 text-xs sm:text-sm text-slate-400">
                    <span class="text-slate-500 font-medium">Sosial Media:</span>
                    <a href="https://github.com/Daffairawan" target="_blank" class="px-3 py-1 rounded-full bg-slate-900 border border-slate-800 hover:border-sky-400 hover:text-white transition-all flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                        GitHub
                    </a>
                    <a href="mailto:daffairawan212@gmail.com" class="px-3 py-1 rounded-full bg-slate-900 border border-slate-800 hover:border-sky-400 hover:text-white transition-all flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        daffairawan212@gmail.com
                    </a>
                </div>
            </div>

            <!-- Right Profile Avatar with Glowing Effect -->
            <div class="w-full lg:w-[40%] flex justify-center lg:justify-end">
                <div class="relative">
                    <!-- Spinning Glow Border (White & Blue) -->
                    <div class="absolute -inset-3 bg-gradient-to-r from-blue-600 via-sky-400 to-blue-400 rounded-full blur-xl opacity-40 animate-spin-slow"></div>
                    
                    <div class="relative w-64 h-64 sm:w-80 sm:h-80 md:w-96 md:h-96 rounded-full p-2 bg-gradient-to-tr from-slate-900 via-slate-800 to-slate-950 border border-slate-700 shadow-2xl overflow-hidden flex items-center justify-center">
                        <img 
                            src="{{ asset('images/foto-saya.jpg') }}" 
                            alt="Revaliano Daffa Irawan" 
                            class="w-full h-full object-cover rounded-full filter contrast-105 hover:scale-105 transition-transform duration-500"
                            onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=800';"
                        >
                    </div>

                    <!-- Floating Badge 1: Web Dev -->
                    <div class="absolute -bottom-2 -left-4 sm:left-0 bg-slate-900/90 border border-slate-700 px-4 py-2 rounded-2xl shadow-xl backdrop-blur-md flex items-center space-x-2 animate-float">
                        <span class="w-3 h-3 rounded-full bg-sky-400 animate-ping"></span>
                        <div class="text-left">
                            <p class="text-[10px] text-slate-400 font-semibold uppercase">Framework</p>
                            <p class="text-xs font-bold text-white">Laravel & Tailwind</p>
                        </div>
                    </div>

                    <!-- Floating Badge 2: UI/UX Designer -->
                    <div class="absolute -top-3 -right-2 sm:right-2 bg-slate-900/90 border border-slate-700 px-4 py-2 rounded-2xl shadow-xl backdrop-blur-md flex items-center space-x-2 animate-float" style="animation-delay: 2.5s;">
                        <span class="text-sky-400 text-base">✦</span>
                        <div class="text-left">
                            <p class="text-[10px] text-slate-400 font-semibold uppercase">Keahlian</p>
                            <p class="text-xs font-bold text-white">UI/UX & Frontend</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- STATS COUNTER STRIP (DINAMIS DARI DATABASE API & GITHUB API) -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14 w-full">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-6 glass-card rounded-2xl border border-slate-800/80">
                <div class="text-center p-3 border-r border-slate-800/60 last:border-none">
                    <p id="stat-projects" class="text-3xl sm:text-4xl font-extrabold text-blue-400">--</p>
                    <p class="text-xs sm:text-sm text-slate-400 mt-1 font-medium">Proyek Portofolio</p>
                </div>
                <div class="text-center p-3 md:border-r border-slate-800/60 last:border-none">
                    <p id="stat-skills" class="text-3xl sm:text-4xl font-extrabold text-sky-400">--</p>
                    <p class="text-xs sm:text-sm text-slate-400 mt-1 font-medium">Keahlian & Stack</p>
                </div>
                <div class="text-center p-3 border-r border-slate-800/60 last:border-none">
                    <p id="stat-certificates" class="text-3xl sm:text-4xl font-extrabold text-blue-300">--</p>
                    <p class="text-xs sm:text-sm text-slate-400 mt-1 font-medium">Sertifikasi & Lisensi</p>
                </div>
                <div class="text-center p-3">
                    <p id="stat-repos" class="text-3xl sm:text-4xl font-extrabold text-white">--</p>
                    <p class="text-xs sm:text-sm text-slate-400 mt-1 font-medium">GitHub Repos Publik</p>
                </div>
            </div>
        </div>
        
    </section>

    <!-- ABOUT SECTION -->
    <section id="about" class="py-24 bg-slate-900/50 relative border-t border-slate-800/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 scroll-reveal">
            
            <!-- Section Title -->
            <div class="text-center mb-16">
                <span class="text-sky-400 text-xs sm:text-sm uppercase font-bold tracking-widest bg-sky-500/10 px-4 py-1.5 rounded-full border border-sky-500/20">
                    Tentang Saya
                </span>
                <h2 class="text-3xl sm:text-5xl font-extrabold text-white mt-4 tracking-tight">
                    Menggabungkan Desain & <span class="text-sky-400">Rekayasa Kode</span>
                </h2>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-sky-400 mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Story / Bio Column -->
                <div class="lg:col-span-7 space-y-6 text-slate-300 leading-relaxed text-base sm:text-lg">
                    <p>
                        Halo! Saya <strong class="text-white">Revaliano Daffa Irawan</strong>, mahasiswa Informatika di <span class="text-sky-400 font-semibold">Universitas Teknokrat Indonesia</span> yang berfokus mendalami Full-Stack Web Development dan UI/UX Design.
                    </p>
                    <p>
                        Saya terbiasa menggabungkan pola pikir rekayasa perangkat lunak dengan sensitivitas estetika desain visual. Mulai dari meriset persona pengguna di Figma, menyusun arsitektur basis data MySQL, hingga mengimplementasikan layout dinamis dengan framework Laravel dan Tailwind CSS.
                    </p>

                    <!-- Key Pillars -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4">
                        <div class="p-4 rounded-xl bg-slate-900 border border-slate-800 hover:border-blue-500/40 transition-colors">
                            <div class="w-10 h-10 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center font-bold text-lg mb-2">
                                01
                            </div>
                            <h4 class="text-white font-bold text-sm mb-1">Clean Architecture</h4>
                            <p class="text-xs text-slate-400">Kode terstruktur, rapi, dan mudah dikembangkan lebih lanjut.</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-900 border border-slate-800 hover:border-sky-400/40 transition-colors">
                            <div class="w-10 h-10 rounded-lg bg-sky-500/10 text-sky-400 flex items-center justify-center font-bold text-lg mb-2">
                                02
                            </div>
                            <h4 class="text-white font-bold text-sm mb-1">User-Centric</h4>
                            <p class="text-xs text-slate-400">Tampilan intuitif dan berpusat pada kenyamanan pengguna.</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-900 border border-slate-800 hover:border-blue-400/40 transition-colors">
                            <div class="w-10 h-10 rounded-lg bg-blue-400/10 text-blue-300 flex items-center justify-center font-bold text-lg mb-2">
                                03
                            </div>
                            <h4 class="text-white font-bold text-sm mb-1">Responsif & Cepat</h4>
                            <p class="text-xs text-slate-400">Performa optimal di berbagai perangkat smartphone hingga desktop.</p>
                        </div>
                    </div>

                    <!-- Quick CV CTA in About -->
                    <div class="pt-2">
                        <a 
                            href="{{ asset('cv/CV-Revaliano-Daffa-Irawan.pdf') }}" 
                            download="CV-Revaliano-Daffa-Irawan.pdf" 
                            target="_blank"
                            class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-full bg-slate-900 border border-slate-700 hover:border-sky-400 text-sm font-semibold text-slate-200 hover:text-white transition-all shadow-md group"
                        >
                            <svg class="w-4 h-4 text-sky-400 group-hover:translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            <span>Unduh Curriculum Vitae (PDF)</span>
                            <span class="text-xs text-sky-300 font-mono bg-sky-500/10 border border-sky-500/20 px-2 py-0.5 rounded-full ml-1">PDF</span>
                        </a>
                    </div>
                </div>

                <!-- Interactive Tech Stack Card with Tabs (Dinamis dari GET /api/skills) -->
                <div class="lg:col-span-5">
                    <div class="glass-card rounded-2xl p-6 sm:p-8 border border-slate-800 shadow-xl">
                        <h3 class="text-xl font-bold text-white mb-4 flex items-center justify-between">
                            <span>Skills & Teknologi</span>
                            <span class="text-[11px] font-mono text-sky-400 bg-sky-500/10 border border-sky-500/20 px-2.5 py-0.5 rounded-full">Live DB API</span>
                        </h3>

                        <!-- Tab Buttons (Vanilla JS) -->
                        <div id="skills-tabs" class="flex p-1 bg-slate-950/80 rounded-xl mb-6 border border-slate-800">
                            <button type="button" data-skill-tab="Frontend" class="flex-1 py-2 text-xs font-bold rounded-lg transition-all bg-blue-600 text-white shadow-md">
                                Frontend
                            </button>
                            <button type="button" data-skill-tab="Backend" class="flex-1 py-2 text-xs font-semibold rounded-lg transition-all text-slate-400 hover:text-white">
                                Backend
                            </button>
                            <button type="button" data-skill-tab="Tools" class="flex-1 py-2 text-xs font-semibold rounded-lg transition-all text-slate-400 hover:text-white">
                                Tools
                            </button>
                            <button type="button" data-skill-tab="all" class="flex-1 py-2 text-xs font-semibold rounded-lg transition-all text-slate-400 hover:text-white">
                                Semua
                            </button>
                        </div>

                        <!-- Dynamic Skills Container -->
                        <div id="skills-container" class="space-y-3 min-h-[220px]">
                            <!-- Initial Loading Skeleton -->
                            <div class="animate-pulse flex items-center justify-between p-3 rounded-xl bg-slate-900 border border-slate-800">
                                <div class="h-4 w-28 bg-slate-800 rounded"></div>
                                <div class="h-5 w-20 bg-slate-800 rounded-full"></div>
                            </div>
                            <div class="animate-pulse flex items-center justify-between p-3 rounded-xl bg-slate-900 border border-slate-800">
                                <div class="h-4 w-32 bg-slate-800 rounded"></div>
                                <div class="h-5 w-20 bg-slate-800 rounded-full"></div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <!-- WIDGET STATISTIK PROFIL GITHUB PUBLIK (EKSTERNAL GITHUB REST API) -->
            <div class="mt-14">
                <div class="glass-card rounded-2xl p-6 sm:p-8 border border-slate-800 shadow-xl">
                    <div id="github-widget-container">
                        <div class="animate-pulse space-y-4">
                            <div class="h-5 w-48 bg-slate-800 rounded"></div>
                            <div class="grid grid-cols-3 gap-3">
                                <div class="h-16 bg-slate-800 rounded-xl"></div>
                                <div class="h-16 bg-slate-800 rounded-xl"></div>
                                <div class="h-16 bg-slate-800 rounded-xl"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES SECTION (NEW TAILWIND COMPONENT) -->
    <section id="services" class="py-24 bg-slate-950 relative border-t border-slate-800/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 scroll-reveal">
                <span class="text-sky-400 text-xs sm:text-sm uppercase font-bold tracking-widest bg-sky-500/10 px-4 py-1.5 rounded-full border border-sky-500/20">
                    Layanan & Keahlian
                </span>
                <h2 class="text-3xl sm:text-5xl font-extrabold text-white mt-4 tracking-tight">
                    Solusi yang Dapat Saya <span class="text-sky-400">Wujudkan</span>
                </h2>
                <p class="text-slate-400 max-w-2xl mx-auto mt-4 text-sm sm:text-base">
                    Memberikan nilai tambah nyata pada setiap produk digital dengan standar kualitas industri.
                </p>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-sky-400 mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Service 1: Web Development -->
                <div class="glass-card rounded-2xl p-7 flex flex-col justify-between hover:-translate-y-2 transition-all duration-300 group scroll-reveal">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-blue-500/10 border border-blue-500/20 text-blue-400 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform shadow-lg">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3 group-hover:text-sky-400 transition-colors">Web Development</h3>
                        <p class="text-slate-400 text-sm leading-relaxed mb-6">
                            Pembuatan website dinamis dan aplikasi web berbasis Laravel & Tailwind CSS dengan kode terstruktur dan aman.
                        </p>
                    </div>
                    <ul class="text-xs text-slate-400 space-y-2 border-t border-slate-800/80 pt-4">
                        <li class="flex items-center"><span class="text-sky-400 mr-2">✓</span> CRUD & Sistem Manajemen</li>
                        <li class="flex items-center"><span class="text-sky-400 mr-2">✓</span> Blade Components</li>
                        <li class="flex items-center"><span class="text-sky-400 mr-2">✓</span> Desain Responsif Total</li>
                    </ul>
                </div>

                <!-- Service 2: UI/UX Design -->
                <div class="glass-card rounded-2xl p-7 flex flex-col justify-between hover:-translate-y-2 transition-all duration-300 group scroll-reveal" style="animation-delay: 0.1s;">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-sky-500/10 border border-sky-500/20 text-sky-400 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform shadow-lg">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3 group-hover:text-sky-400 transition-colors">UI/UX Design</h3>
                        <p class="text-slate-400 text-sm leading-relaxed mb-6">
                            Perancangan antarmuka pengguna interaktif, wireframe, dan prototipe aplikasi yang estetik dan ramah pengguna di Figma.
                        </p>
                    </div>
                    <ul class="text-xs text-slate-400 space-y-2 border-t border-slate-800/80 pt-4">
                        <li class="flex items-center"><span class="text-sky-400 mr-2">✓</span> Figma Wireframe & Prototype</li>
                        <li class="flex items-center"><span class="text-sky-400 mr-2">✓</span> Design System & Tokens</li>
                        <li class="flex items-center"><span class="text-sky-400 mr-2">✓</span> Micro-interaction User Flow</li>
                    </ul>
                </div>

                <!-- Service 3: API & AI Integration -->
                <div class="glass-card rounded-2xl p-7 flex flex-col justify-between hover:-translate-y-2 transition-all duration-300 group scroll-reveal" style="animation-delay: 0.2s;">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-blue-500/10 border border-blue-500/20 text-blue-400 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform shadow-lg">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3 group-hover:text-sky-400 transition-colors">Integrasi AI & API</h3>
                        <p class="text-slate-400 text-sm leading-relaxed mb-6">
                            Penyambungan layanan kecerdasan buatan seperti Google AI Studio (Gemini) dan integrasi REST API modern.
                        </p>
                    </div>
                    <ul class="text-xs text-slate-400 space-y-2 border-t border-slate-800/80 pt-4">
                        <li class="flex items-center"><span class="text-sky-400 mr-2">✓</span> Google AI Studio API</li>
                        <li class="flex items-center"><span class="text-sky-400 mr-2">✓</span> Smart Chatbot / Automation</li>
                        <li class="flex items-center"><span class="text-sky-400 mr-2">✓</span> JSON REST Endpoints</li>
                    </ul>
                </div>

                <!-- Service 4: Website Optimization -->
                <div class="glass-card rounded-2xl p-7 flex flex-col justify-between hover:-translate-y-2 transition-all duration-300 group scroll-reveal" style="animation-delay: 0.3s;">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-sky-500/10 border border-sky-500/20 text-sky-400 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform shadow-lg">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3 group-hover:text-sky-400 transition-colors">Performa & SEO</h3>
                        <p class="text-slate-400 text-sm leading-relaxed mb-6">
                            Optimasi kecepatan rendering halaman, asset bundling, serta penerapan standar SEO ramah mesin pencari.
                        </p>
                    </div>
                    <ul class="text-xs text-slate-400 space-y-2 border-t border-slate-800/80 pt-4">
                        <li class="flex items-center"><span class="text-sky-400 mr-2">✓</span> Semantic HTML5 Tags</li>
                        <li class="flex items-center"><span class="text-sky-400 mr-2">✓</span> Tailwind Utility Purging</li>
                        <li class="flex items-center"><span class="text-sky-400 mr-2">✓</span> Fast Load Performance</li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    <!-- EXPERIENCE & EDUCATION SECTION -->
    <section id="experience" class="py-24 bg-slate-900/60 relative border-t border-slate-800/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 scroll-reveal">
                <span class="text-sky-400 text-xs sm:text-sm uppercase font-bold tracking-widest bg-sky-500/10 px-4 py-1.5 rounded-full border border-sky-500/20">
                    Jejak Langkah
                </span>
                <h2 class="text-3xl sm:text-5xl font-extrabold text-white mt-4 tracking-tight">
                    Pengalaman & <span class="text-sky-400">Pendidikan</span>
                </h2>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-sky-400 mx-auto mt-4 rounded-full"></div>
            </div>
            
            <div id="experiences-container" class="relative border-l-2 border-slate-800 max-w-4xl mx-auto pl-6 sm:pl-10 space-y-12">
                <!-- Initial Loading Skeleton (Digantikan oleh Fetch /api/experiences) -->
                <div class="relative animate-pulse">
                    <div class="absolute -left-[31px] sm:-left-[47px] mt-1.5 w-5 h-5 rounded-full bg-slate-800 border-4 border-slate-700"></div>
                    <div class="glass-card p-6 sm:p-8 rounded-2xl border border-slate-800 space-y-3">
                        <div class="h-5 w-28 bg-slate-800 rounded-full"></div>
                        <div class="h-6 w-2/3 bg-slate-800 rounded"></div>
                        <div class="h-4 w-1/3 bg-slate-800 rounded"></div>
                        <div class="h-4 w-full bg-slate-800 rounded"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CERTIFICATES & ACCOLADES SECTION (NEW TAILWIND COMPONENT) -->
    <section id="certificates" class="py-24 bg-slate-950 relative border-t border-slate-800/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 scroll-reveal">
                <span class="text-sky-400 text-xs sm:text-sm uppercase font-bold tracking-widest bg-sky-500/10 px-4 py-1.5 rounded-full border border-sky-500/20">
                    Pencapaian & Lisensi
                </span>
                <h2 class="text-3xl sm:text-5xl font-extrabold text-white mt-4 tracking-tight">
                    Sertifikasi & <span class="text-sky-400">Penghargaan</span>
                </h2>
                <p class="text-slate-400 max-w-2xl mx-auto mt-4 text-sm sm:text-base">
                    Komitmen berkelanjutan dalam mengasah kemampuan teknis di berbagai kompetisi dan platform internasional.
                </p>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-sky-400 mx-auto mt-4 rounded-full"></div>
            </div>

            <div id="certificates-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Initial Loading Skeleton (Digantikan oleh Fetch /api/certificates) -->
                <div class="glass-card rounded-2xl p-6 border border-slate-800 animate-pulse space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="w-8 h-8 rounded-lg bg-slate-800"></div>
                        <div class="h-5 w-24 rounded-full bg-slate-800"></div>
                    </div>
                    <div class="h-5 w-3/4 bg-slate-800 rounded"></div>
                    <div class="h-3 w-1/2 bg-slate-800 rounded"></div>
                    <div class="h-12 w-full bg-slate-800 rounded"></div>
                </div>
                <div class="glass-card rounded-2xl p-6 border border-slate-800 animate-pulse space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="w-8 h-8 rounded-lg bg-slate-800"></div>
                        <div class="h-5 w-24 rounded-full bg-slate-800"></div>
                    </div>
                    <div class="h-5 w-3/4 bg-slate-800 rounded"></div>
                    <div class="h-3 w-1/2 bg-slate-800 rounded"></div>
                    <div class="h-12 w-full bg-slate-800 rounded"></div>
                </div>
                <div class="glass-card rounded-2xl p-6 border border-slate-800 animate-pulse space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="w-8 h-8 rounded-lg bg-slate-800"></div>
                        <div class="h-5 w-24 rounded-full bg-slate-800"></div>
                    </div>
                    <div class="h-5 w-3/4 bg-slate-800 rounded"></div>
                    <div class="h-3 w-1/2 bg-slate-800 rounded"></div>
                    <div class="h-12 w-full bg-slate-800 rounded"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- PORTFOLIO SECTION (WITH TAILWIND FILTER & MODAL POPUP) -->
    <section id="portfolio" class="py-24 bg-slate-900/60 relative border-t border-slate-800/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 scroll-reveal">
                <span class="text-sky-400 text-xs sm:text-sm uppercase font-bold tracking-widest bg-sky-500/10 px-4 py-1.5 rounded-full border border-sky-500/20">
                    Karya Pilihan
                </span>
                <h2 class="text-3xl sm:text-5xl font-extrabold text-white mt-4 tracking-tight">
                    Proyek & Eksplorasi <span class="text-sky-400">Terbaru</span>
                </h2>
                <p class="text-slate-400 max-w-xl mx-auto mt-4 text-sm sm:text-base">
                    Klik pada kartu proyek untuk melihat deskripsi detail, arsitektur, dan teknologi yang digunakan.
                </p>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-sky-400 mx-auto mt-4 rounded-full"></div>
            </div>

            <!-- Dynamic Category Filter Buttons (Vanilla JS) -->
            <div class="flex flex-wrap items-center justify-center gap-2.5 mb-14 scroll-reveal">
                <button 
                    type="button"
                    data-project-filter="all"
                    class="px-5 py-2.5 rounded-full text-xs sm:text-sm transition-all duration-200 bg-blue-600 text-white font-bold shadow-lg shadow-blue-500/30"
                >
                    Semua Proyek
                </button>
                <button 
                    type="button"
                    data-project-filter="web"
                    class="px-5 py-2.5 rounded-full text-xs sm:text-sm transition-all duration-200 bg-slate-900 text-slate-300 hover:text-white border border-slate-800 hover:border-sky-400/40"
                >
                    Web Development
                </button>
                <button 
                    type="button"
                    data-project-filter="uiux"
                    class="px-5 py-2.5 rounded-full text-xs sm:text-sm transition-all duration-200 bg-slate-900 text-slate-300 hover:text-white border border-slate-800 hover:border-sky-400/40"
                >
                    UI/UX Design
                </button>
                <button 
                    type="button"
                    data-project-filter="ai"
                    class="px-5 py-2.5 rounded-full text-xs sm:text-sm transition-all duration-200 bg-slate-900 text-slate-300 hover:text-white border border-slate-800 hover:border-sky-400/40"
                >
                    AI & Sistem Cerdas
                </button>
            </div>

            <!-- Project Cards Grid (Dinamis dari GET /api/projects) -->
            <div id="projects-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Initial Loading Skeleton -->
                <div class="glass-card rounded-2xl overflow-hidden border border-slate-800 animate-pulse">
                    <div class="aspect-video bg-slate-800"></div>
                    <div class="p-6 space-y-3">
                        <div class="h-6 w-3/4 bg-slate-800 rounded"></div>
                        <div class="h-4 w-full bg-slate-800 rounded"></div>
                        <div class="h-4 w-5/6 bg-slate-800 rounded"></div>
                    </div>
                </div>
                <div class="glass-card rounded-2xl overflow-hidden border border-slate-800 animate-pulse">
                    <div class="aspect-video bg-slate-800"></div>
                    <div class="p-6 space-y-3">
                        <div class="h-6 w-3/4 bg-slate-800 rounded"></div>
                        <div class="h-4 w-full bg-slate-800 rounded"></div>
                        <div class="h-4 w-5/6 bg-slate-800 rounded"></div>
                    </div>
                </div>
                <div class="glass-card rounded-2xl overflow-hidden border border-slate-800 animate-pulse">
                    <div class="aspect-video bg-slate-800"></div>
                    <div class="p-6 space-y-3">
                        <div class="h-6 w-3/4 bg-slate-800 rounded"></div>
                        <div class="h-4 w-full bg-slate-800 rounded"></div>
                        <div class="h-4 w-5/6 bg-slate-800 rounded"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MODAL DETAIL PROYEK (ALPHINE.JS & TAILWIND) -->
    <div 
        x-show="projectModal" 
        x-cloak 
        class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4"
        style="background: rgba(0, 0, 0, 0.85); backdrop-filter: blur(8px);"
    >
        <div 
            @click.away="projectModal = false"
            x-show="projectModal"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="glass-card bg-slate-900 border border-slate-700 rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl relative"
        >
            <!-- Close Button -->
            <button 
                @click="projectModal = false" 
                class="absolute top-4 right-4 z-10 w-9 h-9 rounded-full bg-slate-950/80 text-slate-300 hover:text-white border border-slate-700 flex items-center justify-center transition-colors"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <!-- Modal Image -->
            <div class="aspect-video w-full bg-slate-950 overflow-hidden relative">
                <img :src="activeProject ? activeProject.image : ''" :alt="activeProject ? activeProject.title : ''" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>
            </div>

            <!-- Modal Content Body -->
            <div class="p-6 sm:p-8 space-y-4">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider bg-blue-500/20 text-sky-300 border border-blue-500/30 px-3 py-1 rounded-full" x-text="activeProject ? activeProject.category : ''"></span>
                    <span class="text-xs text-slate-400">Proyek Unggulan</span>
                </div>
                
                <h3 class="text-2xl sm:text-3xl font-extrabold text-white" x-text="activeProject ? activeProject.title : ''"></h3>
                
                <p class="text-slate-300 leading-relaxed text-sm sm:text-base" x-text="activeProject ? activeProject.description : ''"></p>
                
                <div class="pt-4 border-t border-slate-800">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Teknologi yang Digunakan:</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="text-xs font-semibold bg-slate-800 text-sky-300 border border-slate-700 px-3 py-1.5 rounded-lg" x-text="activeProject ? activeProject.tech_stack : ''"></span>
                    </div>
                </div>

                <div class="pt-4 flex flex-wrap justify-end gap-3">
                    <template x-if="activeProject && activeProject.github_url">
                        <a :href="activeProject.github_url" target="_blank" rel="noopener noreferrer" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-sky-300 border border-slate-700 text-sm font-semibold transition-colors">
                            Source Code (GitHub)
                        </a>
                    </template>
                    <template x-if="activeProject && activeProject.demo_url">
                        <a :href="activeProject.demo_url" target="_blank" rel="noopener noreferrer" class="px-4 py-2.5 rounded-xl bg-sky-600/20 hover:bg-sky-600/30 text-sky-300 border border-sky-500/40 text-sm font-semibold transition-colors">
                            Live Demo &rarr;
                        </a>
                    </template>
                    <button @click="projectModal = false" type="button" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm font-semibold transition-colors">
                        Tutup
                    </button>
                    <a href="#contact" @click="projectModal = false" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold shadow-lg transition-colors">
                        Diskusikan Proyek Serupa
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ SECTION (FREQUENTLY ASKED QUESTIONS) -->
    <section id="faq" class="py-20 bg-slate-900/40 relative border-t border-slate-800/60">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 scroll-reveal">
                <span class="text-sky-400 text-xs sm:text-sm uppercase font-bold tracking-widest bg-sky-500/10 px-4 py-1.5 rounded-full border border-sky-500/20">
                    Tanya Jawab
                </span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-white mt-4 tracking-tight">
                    Pertanyaan yang Sering <span class="text-sky-400">Diajukan</span>
                </h2>
                <p class="text-slate-400 max-w-lg mx-auto mt-3 text-sm sm:text-base">
                    Informasi ringkas seputar ketersediaan kolaborasi, estimasi pengerjaan, dan alur pembuatan proyek web.
                </p>
                <div class="w-16 h-1 bg-gradient-to-r from-blue-600 to-sky-400 mx-auto mt-4 rounded-full"></div>
            </div>

            <!-- Accordion Items -->
            <div class="space-y-3.5 scroll-reveal">
                <!-- FAQ Item 1 -->
                <div class="glass-card rounded-2xl border border-slate-800/90 overflow-hidden transition-all duration-200">
                    <button 
                        @click="openFaq === 1 ? openFaq = null : openFaq = 1" 
                        type="button" 
                        class="w-full p-5 text-left flex items-center justify-between text-white font-semibold text-sm sm:text-base hover:text-sky-400 transition-colors"
                    >
                        <span class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-lg bg-sky-500/10 text-sky-400 flex items-center justify-center text-xs font-bold border border-sky-500/20">01</span>
                            Apakah Anda menerima proyek freelance website atau kolaborasi aplikasi?
                        </span>
                        <svg :class="openFaq === 1 ? 'rotate-180 text-sky-400' : 'text-slate-500'" class="w-5 h-5 transition-transform duration-200 flex-shrink-0 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div 
                        x-show="openFaq === 1" 
                        x-transition:enter="transition ease-out duration-200" 
                        x-transition:enter-start="opacity-0 -translate-y-1" 
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-cloak 
                        class="px-5 pb-5 pt-1 text-slate-400 text-sm leading-relaxed border-t border-slate-800/50"
                    >
                        Tentu saja! Saya terbuka untuk pembuatan landing page profesional, company profile, sistem informasi berbasis Laravel, maupun perancangan prototipe UI/UX di Figma baik skala perorangan maupun instansi.
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="glass-card rounded-2xl border border-slate-800/90 overflow-hidden transition-all duration-200">
                    <button 
                        @click="openFaq === 2 ? openFaq = null : openFaq = 2" 
                        type="button" 
                        class="w-full p-5 text-left flex items-center justify-between text-white font-semibold text-sm sm:text-base hover:text-sky-400 transition-colors"
                    >
                        <span class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-lg bg-sky-500/10 text-sky-400 flex items-center justify-center text-xs font-bold border border-sky-500/20">02</span>
                            Berapa lama estimasi pengerjaan untuk sebuah proyek landing page?
                        </span>
                        <svg :class="openFaq === 2 ? 'rotate-180 text-sky-400' : 'text-slate-500'" class="w-5 h-5 transition-transform duration-200 flex-shrink-0 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div 
                        x-show="openFaq === 2" 
                        x-transition:enter="transition ease-out duration-200" 
                        x-transition:enter-start="opacity-0 -translate-y-1" 
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-cloak 
                        class="px-5 pb-5 pt-1 text-slate-400 text-sm leading-relaxed border-t border-slate-800/50"
                    >
                        Rata-rata pengerjaan sebuah landing page responsif berkisar antara 3 hingga 7 hari kerja tergantung kelengkapan konten aset dan kebutuhan fitur interaktif khusus.
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="glass-card rounded-2xl border border-slate-800/90 overflow-hidden transition-all duration-200">
                    <button 
                        @click="openFaq === 3 ? openFaq = null : openFaq = 3" 
                        type="button" 
                        class="w-full p-5 text-left flex items-center justify-between text-white font-semibold text-sm sm:text-base hover:text-sky-400 transition-colors"
                    >
                        <span class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-lg bg-sky-500/10 text-sky-400 flex items-center justify-center text-xs font-bold border border-sky-500/20">03</span>
                            Bagaimana cara memulai konsultasi atau mengajukan pesan kerja sama?
                        </span>
                        <svg :class="openFaq === 3 ? 'rotate-180 text-sky-400' : 'text-slate-500'" class="w-5 h-5 transition-transform duration-200 flex-shrink-0 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div 
                        x-show="openFaq === 3" 
                        x-transition:enter="transition ease-out duration-200" 
                        x-transition:enter-start="opacity-0 -translate-y-1" 
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-cloak 
                        class="px-5 pb-5 pt-1 text-slate-400 text-sm leading-relaxed border-t border-slate-800/50"
                    >
                        Anda dapat langsung mengisi formulir kontak di bawah ini, atau menyalin email saya menggunakan tombol salin cepat untuk mengirimkan tawaran secara langsung. Saya akan membalas secepat mungkin.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section id="contact" class="py-24 bg-slate-950 relative border-t border-slate-800/60 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16 scroll-reveal">
                <span class="text-sky-400 text-xs sm:text-sm uppercase font-bold tracking-widest bg-sky-500/10 px-4 py-1.5 rounded-full border border-sky-500/20">
                    Terhubung
                </span>
                <h2 class="text-3xl sm:text-5xl font-extrabold text-white mt-4 tracking-tight">
                    Hubungi <span class="text-sky-400">Saya</span>
                </h2>
                <p class="mt-4 text-slate-400 max-w-xl mx-auto text-sm sm:text-base">
                    Punya ide proyek, tawaran magang, atau ingin berdiskusi seputar web development? Kirimkan pesan Anda di bawah.
                </p>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-sky-400 mx-auto mt-4 rounded-full"></div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start max-w-6xl mx-auto">
                
                <!-- Contact Info Cards (Left Column) -->
                <div class="lg:col-span-5 space-y-6 scroll-reveal">
                    
                    <div class="glass-card p-6 rounded-2xl border border-slate-800 flex items-start justify-between space-x-4 group">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 rounded-xl bg-blue-500/10 border border-blue-500/20 text-sky-400 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-slate-400 uppercase tracking-wide">Email</h4>
                                <p class="text-white font-bold mt-1 text-sm sm:text-base break-all">daffairawan212@gmail.com</p>
                                <p class="text-xs text-slate-500 mt-1">Balasan cepat dalam 24 jam</p>
                            </div>
                        </div>
                        <button 
                            @click="copyEmail('daffairawan212@gmail.com')" 
                            type="button" 
                            title="Salin Alamat Email"
                            class="p-2 sm:px-3 sm:py-1.5 rounded-lg bg-slate-800/80 hover:bg-blue-600 text-slate-300 hover:text-white border border-slate-700 hover:border-blue-500 text-xs font-medium transition-all flex items-center gap-1.5 flex-shrink-0"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            <span class="hidden sm:inline">Salin</span>
                        </button>
                    </div>

                    <div class="glass-card p-6 rounded-2xl border border-slate-800 flex items-start space-x-4">
                        <div class="w-12 h-12 rounded-xl bg-sky-500/10 border border-sky-500/20 text-sky-400 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-slate-400 uppercase tracking-wide">Lokasi & Kampus</h4>
                            <p class="text-white font-bold mt-1">Universitas Teknokrat Indonesia</p>
                            <p class="text-xs text-slate-500 mt-1">Bandar Lampung, Indonesia</p>
                        </div>
                    </div>

                    <div class="glass-card p-6 rounded-2xl border border-slate-800 flex items-start space-x-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-500/10 border border-blue-500/20 text-sky-400 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-slate-400 uppercase tracking-wide">Status Kerja</h4>
                            <p class="text-white font-bold mt-1">Open to Intern & Freelance</p>
                            <p class="text-xs text-slate-500 mt-1">Siap berkontribusi remote / on-site</p>
                        </div>
                    </div>

                </div>

                <!-- Contact Form (Right Column - Integrasi POST /api/portfolio/messages) -->
                <div class="lg:col-span-7 glass-card p-8 sm:p-10 rounded-3xl border border-slate-800 shadow-2xl scroll-reveal">

                    <!-- Inline Success Alert (muncul setelah HTTP 201 Created) -->
                    <div id="contact-success-alert" class="hidden mb-6 bg-emerald-500/15 border border-emerald-500/50 text-emerald-300 px-4 py-3.5 rounded-xl flex items-center justify-between">
                        <div class="flex items-center text-sm font-semibold">
                            <svg class="w-5 h-5 mr-3 flex-shrink-0 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span id="contact-success-text">Pesan Anda berhasil dikirim!</span>
                        </div>
                        <button type="button" onclick="document.getElementById('contact-success-alert').classList.add('hidden')" class="text-emerald-400 hover:text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <form id="contact-form" novalidate class="space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="sender_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nama Lengkap <span class="text-rose-400">*</span></label>
                                <input 
                                    type="text" 
                                    name="sender_name" 
                                    id="sender_name" 
                                    class="w-full bg-slate-900/90 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm" 
                                    placeholder="Contoh: Revaliano Daffa"
                                >
                                <p id="error-sender_name" class="hidden text-xs text-rose-400 mt-1.5 font-medium"></p>
                            </div>
                            <div>
                                <label for="sender_email" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Alamat Email <span class="text-rose-400">*</span></label>
                                <input 
                                    type="email" 
                                    name="sender_email" 
                                    id="sender_email" 
                                    class="w-full bg-slate-900/90 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm" 
                                    placeholder="daffa@example.com"
                                >
                                <p id="error-sender_email" class="hidden text-xs text-rose-400 mt-1.5 font-medium"></p>
                            </div>
                        </div>
                        <div>
                            <label for="subject" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Subjek Pesan <span class="text-slate-500 normal-case font-normal">(Opsional)</span></label>
                            <input 
                                type="text" 
                                name="subject" 
                                id="subject" 
                                class="w-full bg-slate-900/90 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm" 
                                placeholder="Misal: Tawaran Kolaborasi Proyek Web / Magang"
                            >
                            <p id="error-subject" class="hidden text-xs text-rose-400 mt-1.5 font-medium"></p>
                        </div>
                        <div>
                            <label for="body" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Pesan atau Diskusi Proyek <span class="text-rose-400">*</span></label>
                            <textarea 
                                name="body" 
                                id="body" 
                                rows="5" 
                                class="w-full bg-slate-900/90 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm resize-none" 
                                placeholder="Tuliskan pesan Anda minimal 10 karakter..."
                            ></textarea>
                            <p id="error-body" class="hidden text-xs text-rose-400 mt-1.5 font-medium"></p>
                        </div>
                        <div class="text-right">
                            <button 
                                id="contact-submit-btn"
                                type="submit" 
                                class="w-full sm:w-auto bg-blue-600 hover:bg-blue-500 text-white font-extrabold py-3.5 px-10 rounded-xl shadow-[0_0_20px_rgba(37,99,235,0.4)] hover:shadow-[0_0_30px_rgba(56,189,248,0.6)] transition-all transform hover:-translate-y-0.5 inline-flex items-center justify-center"
                            >
                                <svg id="contact-btn-spinner" class="hidden animate-spin -ml-1 mr-2.5 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span id="contact-btn-text">Kirim Pesan Sekarang</span>
                                <svg id="contact-btn-icon" class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>
    </main>

    <!-- FOOTER (SEMANTIC HTML5) -->
    <footer class="bg-slate-950 border-t border-slate-800/80 py-12 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <!-- Brand Info -->
                <div class="text-center md:text-left">
                    <a href="#home" class="text-2xl font-extrabold text-white tracking-wider">
                        Revaliano Daffa Irawan<span class="text-sky-400">.</span>
                    </a>
                    <p class="text-slate-500 text-xs sm:text-sm mt-1">
                        Informatics Student & Full-Stack Developer • Universitas Teknokrat Indonesia
                    </p>
                </div>

                <!-- Footer Nav Links -->
                <div class="flex flex-wrap justify-center gap-6 text-xs sm:text-sm text-slate-400">
                    <a href="#home" class="hover:text-sky-400 transition-colors">Beranda</a>
                    <a href="#about" class="hover:text-sky-400 transition-colors">Tentang</a>
                    <a href="#services" class="hover:text-sky-400 transition-colors">Layanan</a>
                    <a href="#experience" class="hover:text-sky-400 transition-colors">Pengalaman</a>
                    <a href="#portfolio" class="hover:text-sky-400 transition-colors">Portofolio</a>
                    <a href="#certificates" class="hover:text-sky-400 transition-colors">Sertifikat</a>
                    <a href="#faq" class="hover:text-sky-400 transition-colors">FAQ</a>
                    <a href="#contact" class="hover:text-sky-400 transition-colors">Kontak</a>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t border-slate-900 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
                <p>&copy; {{ date('Y') }} Revaliano Daffa Irawan. Hak Cipta Dilindungi.</p>
                
                <!-- Latihan 4A & 7: Indikator Status Backend & Shortcut Admin Panel -->
                <div class="flex flex-wrap items-center justify-center gap-2">
                    <a href="{{ route('cek.koneksi') }}" target="_blank" title="Klik untuk memverifikasi API status backend" class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-medium transition-all {{ ($dbConnected ?? false) ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 hover:bg-emerald-500/20' : 'bg-amber-500/10 text-amber-400 border border-amber-500/30 hover:bg-amber-500/20' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ ($dbConnected ?? false) ? 'bg-emerald-400 animate-pulse' : 'bg-amber-400' }}"></span>
                        <span>Backend: {{ ($dbConnected ?? false) ? 'MySQL Terhubung (' . ($dbName ?? 'web_porto_laravel') . ')' : 'MySQL Offline (Siap Dihubungkan)' }}</span>
                        <span class="text-[10px] text-slate-500 border-l border-slate-800 pl-1.5">Uji &rarr;</span>
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-slate-900 text-slate-300 hover:text-sky-400 border border-slate-800 hover:border-sky-400/40 transition-all">
                        <span>Admin Panel</span>
                    </a>
                </div>

                <p class="flex items-center gap-1">
                    Dibuat dengan <span class="text-sky-400">♥</span> menggunakan 
                    <span class="text-slate-300 font-semibold">Laravel & Tailwind CSS</span>
                </p>
            </div>
        </div>
    </footer>

    <!-- FLOATING TOAST NOTIFICATION (COPY EMAIL) -->
    <div 
        x-show="copiedToast" 
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-3 sm:translate-y-0 sm:translate-x-3"
        x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed bottom-6 left-6 z-50 bg-slate-900/95 text-white border border-sky-400/50 shadow-2xl rounded-2xl px-5 py-3.5 flex items-center gap-3 backdrop-blur-xl"
    >
        <div class="w-7 h-7 rounded-full bg-sky-500/20 text-sky-400 flex items-center justify-center flex-shrink-0">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
        </div>
        <div>
            <p class="text-xs font-semibold text-white">Email Disalin!</p>
            <p class="text-[11px] text-slate-400">Alamat siap ditempel ke email client Anda.</p>
        </div>
    </div>

    <!-- FLOATING BACK TO TOP BUTTON (ALPHINE.JS) -->
    <button 
        x-show="scrolled" 
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-4"
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })" 
        type="button" 
        class="fixed bottom-6 right-6 z-40 w-12 h-12 rounded-full bg-blue-600 hover:bg-blue-500 text-white shadow-[0_0_20px_rgba(37,99,235,0.5)] flex items-center justify-center transition-all transform hover:scale-110 focus:outline-none"
        aria-label="Kembali ke atas"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
    </button>

    <!-- GLOBAL DYNAMIC TOAST NOTIFICATION CONTAINER (INT-1) -->
    <div id="toast-container" class="fixed top-20 right-4 sm:right-6 z-[70] flex flex-col gap-3 pointer-events-none"></div>

    <!-- Scroll Reveal JavaScript Trigger -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const reveals = document.querySelectorAll('.scroll-reveal');
            
            const revealOnScroll = () => {
                for (let i = 0; i < reveals.length; i++) {
                    const windowHeight = window.innerHeight;
                    const elementTop = reveals[i].getBoundingClientRect().top;
                    const elementVisible = 90;
                    
                    if (elementTop < windowHeight - elementVisible) {
                        reveals[i].classList.add('active');
                    }
                }
            };
            
            window.addEventListener('scroll', revealOnScroll);
            revealOnScroll(); // Trigger initial on load
        });
    </script>

    <!-- Vanilla Asynchronous Fetch API Integration (Latihan 6 / INT-1) -->
    <script defer src="{{ asset('js/portfolio-api.js') }}"></script>
</body>
</html>

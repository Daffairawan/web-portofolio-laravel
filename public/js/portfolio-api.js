/**
 * ============================================================================
 * Praktikum Pemrograman Web 2 - Latihan 6 (INT-1)
 * Integrasi Frontend & Backend Menggunakan Vanilla Asynchronous Fetch API
 * Studi Kasus: Website Portofolio Mahasiswa
 * ============================================================================
 */

(function () {
    'use strict';

    const GITHUB_USERNAME = 'Daffairawan';

    // State aplikasi sisi klien
    const state = {
        skills: [],
        activeSkillCategory: 'Frontend',
        projects: [],
        activeProjectFilter: 'all',
    };

    // =========================================================================
    // 1. UTILITAS KEAMANAN (XSS SANITIZATION) & FORMAT TANGGAL
    // =========================================================================

    /**
     * Sanitasi string sebelum dimasukkan ke Template Literal HTML untuk mencegah XSS.
     * @param {string|number|null|undefined} str
     * @returns {string}
     */
    function escapeHTML(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    /**
     * Sanitasi URL agar hanya mengizinkan http(s) atau path relatif lokal.
     * @param {string|null|undefined} url
     * @returns {string}
     */
    function sanitizeURL(url) {
        if (!url) return '#';
        const trimmed = String(url).trim();
        if (trimmed.startsWith('/') || trimmed.startsWith('http://') || trimmed.startsWith('https://')) {
            return escapeHTML(trimmed);
        }
        return '#';
    }

    /**
     * Format tanggal ISO ke format Indonesia ringkas (mis. "Agu 2023" atau "2024").
     * @param {string|null} dateStr
     * @param {boolean} yearOnly
     * @returns {string}
     */
    function formatDateID(dateStr, yearOnly = false) {
        if (!dateStr) return '-';
        const date = new Date(dateStr);
        if (Number.isNaN(date.getTime())) return escapeHTML(dateStr);
        if (yearOnly) return String(date.getFullYear());
        return date.toLocaleDateString('id-ID', { month: 'short', year: 'numeric' });
    }

    // =========================================================================
    // 2. SISTEM TOAST NOTIFICATION GLOBAL
    // =========================================================================

    /**
     * Menampilkan Toast Notification di sudut kanan atas.
     * @param {string} title
     * @param {string} message
     * @param {'success'|'error'|'warning'} type
     */
    function showToast(title, message, type = 'success') {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const styles = {
            success: {
                border: 'border-emerald-500/50',
                iconBg: 'bg-emerald-500/20 text-emerald-400',
                icon: '<path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>',
            },
            error: {
                border: 'border-rose-500/50',
                iconBg: 'bg-rose-500/20 text-rose-400',
                icon: '<path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>',
            },
            warning: {
                border: 'border-amber-500/50',
                iconBg: 'bg-amber-500/20 text-amber-400',
                icon: '<path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>',
            },
        };

        const cfg = styles[type] || styles.success;
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto w-80 sm:w-96 bg-slate-900/95 text-white border ${cfg.border} shadow-2xl rounded-2xl px-4 py-3.5 flex items-start gap-3 backdrop-blur-xl transition-all duration-300 transform translate-x-6 opacity-0`;
        toast.innerHTML = `
            <div class="w-8 h-8 rounded-full ${cfg.iconBg} flex items-center justify-center flex-shrink-0 mt-0.5">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">${cfg.icon}</svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-bold text-white">${escapeHTML(title)}</p>
                <p class="text-xs text-slate-300 mt-0.5 leading-relaxed">${escapeHTML(message)}</p>
            </div>
            <button type="button" class="text-slate-400 hover:text-white transition-colors p-1" aria-label="Tutup notifikasi">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        `;

        const closeBtn = toast.querySelector('button');
        const removeToast = () => {
            toast.classList.add('translate-x-6', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        };
        closeBtn.addEventListener('click', removeToast);

        container.appendChild(toast);
        requestAnimationFrame(() => {
            toast.classList.remove('translate-x-6', 'opacity-0');
        });

        setTimeout(removeToast, 5000);
    }

    // =========================================================================
    // 3. STATE MANAGEMENT TEMPLATES (LOADING SKELETON, EMPTY, ERROR)
    // =========================================================================

    function renderErrorState(message, retryCallbackName, colSpanFull = true) {
        const spanClass = colSpanFull ? 'col-span-full' : '';
        return `
            <div class="${spanClass} glass-card rounded-2xl p-8 border border-rose-500/30 bg-rose-500/5 text-center">
                <div class="w-12 h-12 rounded-full bg-rose-500/15 text-rose-400 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-white mb-1">Gagal Memuat Data</p>
                <p class="text-xs text-slate-400 mb-4">${escapeHTML(message)}</p>
                <button type="button" onclick="window.PortfolioAPI.${retryCallbackName}()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-800 hover:bg-blue-600 text-xs font-semibold text-white border border-slate-700 hover:border-blue-500 transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    <span>Coba Lagi</span>
                </button>
            </div>
        `;
    }

    function renderEmptyState(message, colSpanFull = true) {
        const spanClass = colSpanFull ? 'col-span-full' : '';
        return `
            <div class="${spanClass} glass-card rounded-2xl p-10 border border-slate-800 text-center">
                <p class="text-sm font-semibold text-slate-300">${escapeHTML(message)}</p>
                <p class="text-xs text-slate-500 mt-1">Belum ada data yang tersedia untuk ditampilkan saat ini.</p>
            </div>
        `;
    }

    function renderSkillsSkeleton() {
        return Array.from({ length: 4 }).map(() => `
            <div class="animate-pulse flex items-center justify-between p-3 rounded-xl bg-slate-900 border border-slate-800">
                <div class="h-4 w-28 bg-slate-800 rounded"></div>
                <div class="h-5 w-20 bg-slate-800 rounded-full"></div>
            </div>
        `).join('');
    }

    function renderExperiencesSkeleton() {
        return Array.from({ length: 2 }).map(() => `
            <div class="relative animate-pulse">
                <div class="absolute -left-[31px] sm:-left-[47px] mt-1.5 w-5 h-5 rounded-full bg-slate-800 border-4 border-slate-700"></div>
                <div class="glass-card p-6 sm:p-8 rounded-2xl border border-slate-800 space-y-3">
                    <div class="h-5 w-28 bg-slate-800 rounded-full"></div>
                    <div class="h-6 w-2/3 bg-slate-800 rounded"></div>
                    <div class="h-4 w-1/3 bg-slate-800 rounded"></div>
                    <div class="h-4 w-full bg-slate-800 rounded"></div>
                </div>
            </div>
        `).join('');
    }

    function renderCertificatesSkeleton() {
        return Array.from({ length: 3 }).map(() => `
            <div class="glass-card rounded-2xl p-6 border border-slate-800 animate-pulse space-y-4">
                <div class="flex items-center justify-between">
                    <div class="w-8 h-8 rounded-lg bg-slate-800"></div>
                    <div class="h-5 w-24 rounded-full bg-slate-800"></div>
                </div>
                <div class="h-5 w-3/4 bg-slate-800 rounded"></div>
                <div class="h-3 w-1/2 bg-slate-800 rounded"></div>
                <div class="h-12 w-full bg-slate-800 rounded"></div>
            </div>
        `).join('');
    }

    function renderProjectsSkeleton() {
        return Array.from({ length: 3 }).map(() => `
            <div class="glass-card rounded-2xl overflow-hidden border border-slate-800 animate-pulse">
                <div class="aspect-video bg-slate-800"></div>
                <div class="p-6 space-y-3">
                    <div class="h-6 w-3/4 bg-slate-800 rounded"></div>
                    <div class="h-4 w-full bg-slate-800 rounded"></div>
                    <div class="h-4 w-5/6 bg-slate-800 rounded"></div>
                    <div class="flex gap-2 pt-2">
                        <div class="h-6 w-16 bg-slate-800 rounded"></div>
                        <div class="h-6 w-16 bg-slate-800 rounded"></div>
                    </div>
                </div>
            </div>
        `).join('');
    }

    function renderGithubSkeleton() {
        return `
            <div class="animate-pulse space-y-5">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-slate-800"></div>
                    <div class="space-y-2 flex-1">
                        <div class="h-5 w-40 bg-slate-800 rounded"></div>
                        <div class="h-3 w-64 bg-slate-800 rounded"></div>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div class="h-16 bg-slate-800 rounded-xl"></div>
                    <div class="h-16 bg-slate-800 rounded-xl"></div>
                    <div class="h-16 bg-slate-800 rounded-xl"></div>
                </div>
            </div>
        `;
    }

    // =========================================================================
    // 4. FETCH DATA PROFIL (GET /api/profile)
    // =========================================================================

    async function loadProfile() {
        try {
            const response = await fetch('/api/profile', {
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) return;
            const result = await response.json();
            if (!result.success || !result.data) return;

            const p = result.data;
            const setText = (selector, value) => {
                if (!value) return;
                document.querySelectorAll(selector).forEach((el) => {
                    el.textContent = value;
                });
            };

            setText('[data-profile-headline]', p.headline);
            setText('[data-profile-bio]', p.bio);
            setText('[data-profile-email]', p.email);
            setText('[data-profile-location]', p.location);
        } catch (err) {
            // Mempertahankan konten fallback HTML apabila server API tidak terjangkau
            console.warn('Profile API tidak tersedia, menggunakan fallback HTML:', err.message);
        }
    }

    // =========================================================================
    // 5. FETCH DATA KEAHLIAN / SKILLS (GET /api/skills)
    // =========================================================================

    function renderSkillsList() {
        const container = document.getElementById('skills-container');
        if (!container) return;

        const filtered = state.activeSkillCategory === 'all'
            ? state.skills
            : state.skills.filter((s) =>
                (s.category || '').toLowerCase() === state.activeSkillCategory.toLowerCase()
            );

        if (filtered.length === 0) {
            container.innerHTML = renderEmptyState(`Belum ada keahlian pada kategori ${state.activeSkillCategory}.`, false);
            return;
        }

        container.innerHTML = filtered.map((skill) => `
            <div class="flex items-center justify-between p-3 rounded-xl bg-slate-900 border border-slate-800 hover:border-sky-400/40 transition-all">
                <div class="flex items-center gap-2.5">
                    <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                    <span class="font-semibold text-white text-sm">${escapeHTML(skill.name)}</span>
                </div>
                <span class="text-xs text-sky-300 font-mono bg-sky-500/10 border border-sky-500/20 px-2.5 py-1 rounded-full">
                    ${escapeHTML(skill.level || skill.category)}
                </span>
            </div>
        `).join('');
    }

    function bindSkillTabs() {
        const buttons = document.querySelectorAll('[data-skill-tab]');
        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.activeSkillCategory = btn.getAttribute('data-skill-tab');

                buttons.forEach((b) => {
                    const isActive = b === btn;
                    b.className = isActive
                        ? 'flex-1 py-2 text-xs font-bold rounded-lg transition-all bg-blue-600 text-white shadow-md'
                        : 'flex-1 py-2 text-xs font-semibold rounded-lg transition-all text-slate-400 hover:text-white';
                });

                renderSkillsList();
            });
        });
    }

    async function loadSkills() {
        const container = document.getElementById('skills-container');
        if (!container) return;

        container.innerHTML = renderSkillsSkeleton();

        try {
            const response = await fetch('/api/skills', {
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const result = await response.json();
            if (!result.success) throw new Error(result.message || 'Gagal memuat skills');

            state.skills = Array.isArray(result.data) ? result.data : [];

            const statEl = document.getElementById('stat-skills');
            if (statEl) statEl.textContent = `${state.skills.length}+`;

            renderSkillsList();
        } catch (err) {
            container.innerHTML = renderErrorState(
                'Tidak dapat mengambil daftar keahlian dari server API.',
                'loadSkills',
                false
            );
            showToast('Gagal Memuat Skills', err.message, 'error');
        }
    }

    // =========================================================================
    // 6. FETCH DATA PENGALAMAN (GET /api/experiences)
    // =========================================================================

    async function loadExperiences() {
        const container = document.getElementById('experiences-container');
        if (!container) return;

        container.innerHTML = renderExperiencesSkeleton();

        try {
            const response = await fetch('/api/experiences', {
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const result = await response.json();
            if (!result.success) throw new Error(result.message || 'Gagal memuat pengalaman');

            const items = Array.isArray(result.data) ? result.data : [];
            if (items.length === 0) {
                container.innerHTML = renderEmptyState('Belum ada riwayat pengalaman atau pendidikan.', false);
                return;
            }

            const typeBadges = {
                education: 'Pendidikan',
                organization: 'Organisasi',
                work: 'Pengalaman / Proyek',
            };

            container.innerHTML = items.map((exp) => {
                const startYear = formatDateID(exp.start_date, false);
                const endYear = exp.is_current ? 'Sekarang' : formatDateID(exp.end_date, false);
                const badgeLabel = typeBadges[exp.type] || 'Pengalaman';

                return `
                    <div class="relative group">
                        <div class="absolute -left-[31px] sm:-left-[47px] mt-1.5 w-5 h-5 rounded-full bg-slate-900 border-4 border-blue-500 group-hover:border-sky-400 transition-all duration-300 shadow-[0_0_15px_rgba(59,130,246,0.6)]"></div>
                        <div class="glass-card p-6 sm:p-8 rounded-2xl border border-slate-800 hover:border-blue-500/50 transition-all duration-300 transform group-hover:-translate-y-1">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 text-sky-300 text-xs font-bold tracking-wide">
                                    📅 ${escapeHTML(startYear)} — ${escapeHTML(endYear)}
                                </span>
                                <span class="text-xs text-slate-400 bg-slate-800/80 border border-slate-700 px-2.5 py-0.5 rounded-full font-medium">
                                    ${escapeHTML(badgeLabel)}
                                </span>
                            </div>
                            <h3 class="text-xl sm:text-2xl font-bold text-white mb-1 group-hover:text-sky-400 transition-colors">
                                ${escapeHTML(exp.title)}
                            </h3>
                            <h4 class="text-sm sm:text-base text-sky-400 font-semibold mb-4">
                                🏢 ${escapeHTML(exp.organization)}
                            </h4>
                            <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                                ${escapeHTML(exp.description)}
                            </p>
                        </div>
                    </div>
                `;
            }).join('');
        } catch (err) {
            container.innerHTML = renderErrorState(
                'Gagal memuat riwayat pengalaman dari /api/experiences.',
                'loadExperiences',
                false
            );
        }
    }

    // =========================================================================
    // 7. FETCH DATA SERTIFIKAT (GET /api/certificates)
    // =========================================================================

    async function loadCertificates() {
        const container = document.getElementById('certificates-container');
        if (!container) return;

        container.innerHTML = renderCertificatesSkeleton();

        try {
            const response = await fetch('/api/certificates', {
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const result = await response.json();
            if (!result.success) throw new Error(result.message || 'Gagal memuat sertifikat');

            const items = Array.isArray(result.data) ? result.data : [];

            const statEl = document.getElementById('stat-certificates');
            if (statEl) statEl.textContent = `${items.length}+`;

            if (items.length === 0) {
                container.innerHTML = renderEmptyState('Belum ada sertifikat yang ditambahkan.');
                return;
            }

            container.innerHTML = items.map((cert) => {
                const issuedFormatted = formatDateID(cert.issued_date, false);
                const credLink = cert.credential_url
                    ? `<a href="${sanitizeURL(cert.credential_url)}" target="_blank" rel="noopener noreferrer" class="text-sky-400 hover:text-sky-300 font-semibold inline-flex items-center gap-1 transition-colors">Lihat Kredensial &rarr;</a>`
                    : `<span class="text-sky-400 font-semibold">${escapeHTML(formatDateID(cert.issued_date, true))}</span>`;

                return `
                    <div class="glass-card rounded-2xl p-6 border border-slate-800 flex flex-col justify-between hover:border-blue-500/50 transition-all duration-300 group">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-2xl">🎓</span>
                                <span class="text-[10px] font-bold uppercase tracking-wider bg-blue-500/20 text-sky-300 border border-blue-500/30 px-2.5 py-1 rounded-full">
                                    Verified Certificate
                                </span>
                            </div>
                            <h3 class="text-lg font-bold text-white group-hover:text-sky-400 transition-colors mb-2">
                                ${escapeHTML(cert.title)}
                            </h3>
                            <p class="text-xs text-sky-400 font-medium mb-3">
                                ${escapeHTML(cert.issuer)} (${escapeHTML(issuedFormatted)})
                            </p>
                            <p class="text-xs text-slate-400 leading-relaxed">
                                ${escapeHTML(cert.description || 'Sertifikasi kompetensi resmi.')}
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-800/80 flex items-center justify-between text-xs text-slate-400">
                            <span>${escapeHTML(cert.issuer)}</span>
                            ${credLink}
                        </div>
                    </div>
                `;
            }).join('');
        } catch (err) {
            container.innerHTML = renderErrorState(
                'Gagal mengambil daftar sertifikat dari /api/certificates.',
                'loadCertificates'
            );
            showToast('Gagal Memuat Sertifikat', err.message, 'error');
        }
    }

    // =========================================================================
    // 8. FETCH DATA PROYEK & FILTER DINAMIS (GET /api/projects)
    // =========================================================================

    function detectProjectCategory(project) {
        const skillsText = Array.isArray(project.skills)
            ? project.skills.map((s) => s.name).join(' ')
            : '';
        const text = `${project.title || ''} ${project.summary || ''} ${skillsText}`.toLowerCase();

        if (text.includes('figma') || text.includes('ui/ux') || text.includes('canva')) {
            return 'uiux';
        }
        if (text.includes('ai') || text.includes('chatbot') || text.includes('machine')) {
            return 'ai';
        }
        return 'web';
    }

    function renderProjectsGrid() {
        const container = document.getElementById('projects-container');
        if (!container) return;

        const filtered = state.activeProjectFilter === 'all'
            ? state.projects
            : state.projects.filter((p) => detectProjectCategory(p) === state.activeProjectFilter);

        if (filtered.length === 0) {
            container.innerHTML = renderEmptyState('Tidak ada proyek yang sesuai dengan kategori filter ini.');
            return;
        }

        container.innerHTML = filtered.map((project) => {
            const categoryTag = detectProjectCategory(project);
            const fallbackImg = 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&q=80&w=800';
            const thumbnail = project.thumbnail_url ? sanitizeURL(project.thumbnail_url) : fallbackImg;

            const skillsArray = Array.isArray(project.skills) ? project.skills : [];
            const techStackStr = skillsArray.map((s) => s.name).join(', ') || 'Full-Stack Web';

            const skillsPills = skillsArray.length > 0
                ? skillsArray.map((s) => `
                    <span class="text-xs font-semibold bg-slate-800 text-slate-300 border border-slate-700 px-2.5 py-1 rounded-md">
                        ${escapeHTML(s.name)}
                    </span>
                `).join('')
                : `<span class="text-xs font-semibold bg-slate-800 text-slate-300 border border-slate-700 px-2.5 py-1 rounded-md">Web App</span>`;

            const featuredBadge = project.is_featured
                ? `<span class="text-[10px] font-bold uppercase tracking-wider bg-amber-500/20 text-amber-300 border border-amber-400/30 px-2.5 py-1 rounded-full">★ Unggulan</span>`
                : '';

            return `
                <div class="group glass-card rounded-2xl overflow-hidden border border-slate-800 hover:border-blue-500/50 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="aspect-video relative overflow-hidden bg-slate-950">
                            <img
                                src="${thumbnail}"
                                alt="${escapeHTML(project.title)}"
                                class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out opacity-85 group-hover:opacity-100"
                                onerror="this.onerror=null; this.src='${fallbackImg}';"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-dark via-transparent to-transparent opacity-80"></div>
                            <div class="absolute top-3 left-3 flex items-center gap-2">
                                <span class="text-[10px] font-bold uppercase tracking-wider bg-dark/80 backdrop-blur-md text-sky-300 border border-sky-400/30 px-3 py-1 rounded-full">
                                    ${escapeHTML(categoryTag.toUpperCase())}
                                </span>
                                ${featuredBadge}
                            </div>
                        </div>

                        <div class="p-6">
                            <h3 class="text-xl font-bold text-white group-hover:text-sky-400 transition-colors mb-2">
                                ${escapeHTML(project.title)}
                            </h3>
                            <p class="text-slate-400 text-sm line-clamp-3 mb-4 leading-relaxed">
                                ${escapeHTML(project.summary || project.description)}
                            </p>
                            <div class="flex flex-wrap gap-1.5 mb-2">
                                ${skillsPills}
                            </div>
                        </div>
                    </div>

                    <div class="p-6 pt-0">
                        <button
                            type="button"
                            data-project-detail-id="${escapeHTML(project.id)}"
                            data-project-category="${escapeHTML(categoryTag.toUpperCase())}"
                            data-project-tech="${escapeHTML(techStackStr)}"
                            class="w-full py-2.5 px-4 rounded-xl bg-slate-800/80 hover:bg-blue-600 hover:text-white text-slate-200 text-xs sm:text-sm font-semibold transition-all duration-300 flex items-center justify-center gap-2 border border-slate-700 hover:border-blue-500"
                        >
                            <span>Lihat Detail Proyek</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                    </div>
                </div>
            `;
        }).join('');

        // Bind klik detail modal pada tombol baru
        container.querySelectorAll('[data-project-detail-id]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = Number(btn.getAttribute('data-project-detail-id'));
                const project = state.projects.find((p) => Number(p.id) === id);
                if (!project) return;

                window.dispatchEvent(new CustomEvent('open-project-modal', {
                    detail: {
                        title: project.title,
                        description: project.description,
                        tech_stack: btn.getAttribute('data-project-tech'),
                        image: project.thumbnail_url || 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&q=80&w=800',
                        category: btn.getAttribute('data-project-category'),
                        demo_url: project.demo_url,
                        github_url: project.github_url,
                    },
                }));
            });
        });
    }

    function bindProjectFilters() {
        const buttons = document.querySelectorAll('[data-project-filter]');
        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.activeProjectFilter = btn.getAttribute('data-project-filter');

                buttons.forEach((b) => {
                    const isActive = b === btn;
                    b.className = isActive
                        ? 'px-5 py-2.5 rounded-full text-xs sm:text-sm transition-all duration-200 bg-blue-600 text-white font-bold shadow-lg shadow-blue-500/30'
                        : 'px-5 py-2.5 rounded-full text-xs sm:text-sm transition-all duration-200 bg-slate-900 text-slate-300 hover:text-white border border-slate-800 hover:border-sky-400/40';
                });

                renderProjectsGrid();
            });
        });
    }

    async function loadProjects() {
        const container = document.getElementById('projects-container');
        if (!container) return;

        container.innerHTML = renderProjectsSkeleton();

        try {
            const response = await fetch('/api/projects', {
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const result = await response.json();
            if (!result.success) throw new Error(result.message || 'Gagal memuat proyek');

            state.projects = Array.isArray(result.data) ? result.data : [];

            const statEl = document.getElementById('stat-projects');
            if (statEl) statEl.textContent = `${state.projects.length}+`;

            renderProjectsGrid();
        } catch (err) {
            container.innerHTML = renderErrorState(
                'Gagal memuat daftar proyek portofolio dari /api/projects.',
                'loadProjects'
            );
            showToast('Gagal Memuat Proyek', err.message, 'error');
        }
    }

    // =========================================================================
    // 9. INTEGRASI API PUBLIK EKSTERNAL: GITHUB REST API
    // =========================================================================

    async function loadGithubProfile() {
        const container = document.getElementById('github-widget-container');
        if (!container) return;

        container.innerHTML = renderGithubSkeleton();

        try {
            const [userRes, reposRes] = await Promise.all([
                fetch(`https://api.github.com/users/${GITHUB_USERNAME}`, {
                    headers: { Accept: 'application/vnd.github.v3+json' },
                }),
                fetch(`https://api.github.com/users/${GITHUB_USERNAME}/repos?sort=updated&per_page=3`, {
                    headers: { Accept: 'application/vnd.github.v3+json' },
                }),
            ]);

            if (!userRes.ok) {
                throw new Error(`GitHub API HTTP ${userRes.status}`);
            }

            const user = await userRes.json();
            const repos = reposRes.ok ? await reposRes.json() : [];

            // Update stat repo pada Hero Counter Strip
            const statRepoEl = document.getElementById('stat-repos');
            if (statRepoEl && typeof user.public_repos === 'number') {
                statRepoEl.textContent = `${user.public_repos}`;
            }

            const reposHtml = Array.isArray(repos) && repos.length > 0
                ? repos.map((repo) => `
                    <a href="${sanitizeURL(repo.html_url)}" target="_blank" rel="noopener noreferrer" class="block p-3.5 rounded-xl bg-slate-900/90 border border-slate-800 hover:border-sky-400/50 transition-all group">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <span class="text-xs font-bold text-white group-hover:text-sky-400 truncate">${escapeHTML(repo.name)}</span>
                            <span class="text-[11px] text-amber-300 flex-shrink-0">★ ${escapeHTML(repo.stargazers_count)}</span>
                        </div>
                        <p class="text-[11px] text-slate-400 line-clamp-1 mb-2">${escapeHTML(repo.description || 'Repositori proyek di GitHub')}</p>
                        <div class="flex items-center justify-between text-[10px] text-slate-500">
                            <span class="px-2 py-0.5 rounded bg-slate-800 text-sky-300 font-mono">${escapeHTML(repo.language || 'Code')}</span>
                            <span>Update: ${escapeHTML(formatDateID(repo.updated_at, false))}</span>
                        </div>
                    </a>
                `).join('')
                : '<p class="text-xs text-slate-500 col-span-full">Tidak ada repositori publik terbaru.</p>';

            container.innerHTML = `
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-6 pb-6 border-b border-slate-800/80">
                    <div class="flex items-center gap-4">
                        <img src="${sanitizeURL(user.avatar_url)}" alt="${escapeHTML(user.login)}" class="w-16 h-16 rounded-2xl border-2 border-sky-400/40 object-cover shadow-lg">
                        <div>
                            <div class="flex items-center gap-2">
                                <h4 class="text-lg font-extrabold text-white">${escapeHTML(user.name || user.login)}</h4>
                                <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">Live GitHub API</span>
                            </div>
                            <p class="text-xs text-sky-400 font-mono">@${escapeHTML(user.login)}</p>
                            <p class="text-xs text-slate-400 mt-1 max-w-md">${escapeHTML(user.bio || 'Informatics Student & Full-Stack Web Developer')}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3 text-center">
                        <div class="px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800">
                            <p class="text-xl font-extrabold text-sky-400">${escapeHTML(user.public_repos)}</p>
                            <p class="text-[10px] text-slate-400 uppercase font-semibold">Repositori</p>
                        </div>
                        <div class="px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800">
                            <p class="text-xl font-extrabold text-blue-400">${escapeHTML(user.followers)}</p>
                            <p class="text-[10px] text-slate-400 uppercase font-semibold">Followers</p>
                        </div>
                        <div class="px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800">
                            <p class="text-xl font-extrabold text-white">${escapeHTML(user.following)}</p>
                            <p class="text-[10px] text-slate-400 uppercase font-semibold">Following</p>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Repositori Terbaru di GitHub</p>
                        <a href="${sanitizeURL(user.html_url)}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-sky-400 hover:text-sky-300">Buka Profil GitHub &rarr;</a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        ${reposHtml}
                    </div>
                </div>
            `;
        } catch (err) {
            container.innerHTML = `
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                    <div>
                        <p class="text-sm font-bold text-white">Statistik GitHub (@${escapeHTML(GITHUB_USERNAME)})</p>
                        <p class="text-xs text-slate-400 mt-1">Gagal memuat data langsung dari GitHub REST API (${escapeHTML(err.message)}).</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.PortfolioAPI.loadGithubProfile()" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-blue-600 text-xs font-semibold text-white border border-slate-700 transition-all">Muat Ulang</button>
                        <a href="https://github.com/${escapeHTML(GITHUB_USERNAME)}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-xs font-semibold text-white transition-all">Kunjungi GitHub</a>
                    </div>
                </div>
            `;
        }
    }

    // =========================================================================
    // 10. FORM KONTAK INTERAKTIF (POST /api/portfolio/messages + VALIDASI 422)
    // =========================================================================

    function clearFormErrors() {
        const fields = ['sender_name', 'sender_email', 'subject', 'body'];
        fields.forEach((field) => {
            const input = document.getElementById(field);
            const errorEl = document.getElementById(`error-${field}`);
            if (input) {
                input.classList.remove('border-rose-500', 'ring-1', 'ring-rose-500');
                input.classList.add('border-slate-700');
            }
            if (errorEl) {
                errorEl.textContent = '';
                errorEl.classList.add('hidden');
            }
        });
    }

    function showInlineValidationErrors(errors) {
        if (!errors || typeof errors !== 'object') return;
        Object.entries(errors).forEach(([field, messages]) => {
            const input = document.getElementById(field);
            const errorEl = document.getElementById(`error-${field}`);
            if (input) {
                input.classList.remove('border-slate-700');
                input.classList.add('border-rose-500', 'ring-1', 'ring-rose-500');
            }
            if (errorEl && Array.isArray(messages) && messages.length > 0) {
                errorEl.textContent = messages[0];
                errorEl.classList.remove('hidden');
            }
        });
    }

    function setSubmitLoading(isLoading) {
        const btn = document.getElementById('contact-submit-btn');
        const btnText = document.getElementById('contact-btn-text');
        const spinner = document.getElementById('contact-btn-spinner');
        const sendIcon = document.getElementById('contact-btn-icon');

        if (!btn) return;
        btn.disabled = isLoading;
        if (isLoading) {
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            if (btnText) btnText.textContent = 'Mengirim Pesan...';
            if (spinner) spinner.classList.remove('hidden');
            if (sendIcon) sendIcon.classList.add('hidden');
        } else {
            btn.classList.remove('opacity-75', 'cursor-not-allowed');
            if (btnText) btnText.textContent = 'Kirim Pesan Sekarang';
            if (spinner) spinner.classList.add('hidden');
            if (sendIcon) sendIcon.classList.remove('hidden');
        }
    }

    function initContactForm() {
        const form = document.getElementById('contact-form');
        if (!form) return;

        // Bersihkan highlight error saat pengguna mulai mengetik ulang
        ['sender_name', 'sender_email', 'subject', 'body'].forEach((field) => {
            const input = document.getElementById(field);
            if (input) {
                input.addEventListener('input', () => {
                    input.classList.remove('border-rose-500', 'ring-1', 'ring-rose-500');
                    input.classList.add('border-slate-700');
                    const errorEl = document.getElementById(`error-${field}`);
                    if (errorEl) errorEl.classList.add('hidden');
                });
            }
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearFormErrors();

            const successBanner = document.getElementById('contact-success-alert');
            if (successBanner) successBanner.classList.add('hidden');

            const payload = {
                sender_name: document.getElementById('sender_name')?.value || '',
                sender_email: document.getElementById('sender_email')?.value || '',
                subject: document.getElementById('subject')?.value || '',
                body: document.getElementById('body')?.value || '',
            };

            setSubmitLoading(true);

            try {
                const response = await fetch('/api/portfolio/messages', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const result = await response.json().catch(() => ({}));

                if (response.status === 201 && result.success) {
                    form.reset();
                    if (successBanner) {
                        const msgSpan = document.getElementById('contact-success-text');
                        if (msgSpan) msgSpan.textContent = result.message || 'Pesan berhasil dikirim!';
                        successBanner.classList.remove('hidden');
                    }
                    showToast('Pesan Terkirim!', result.message || 'Terima kasih, pesan Anda telah tersimpan.', 'success');
                } else if (response.status === 422) {
                    showInlineValidationErrors(result.errors);
                    showToast('Validasi Gagal (422)', result.message || 'Mohon periksa kembali isian formulir Anda.', 'warning');
                } else if (response.status === 429) {
                    showToast('Batas Pengiriman Tercapai (429)', 'Terlalu banyak percobaan. Silakan tunggu 1 menit sebelum mengirim kembali.', 'warning');
                } else {
                    throw new Error(result.message || `Terjadi kesalahan pada server (HTTP ${response.status}).`);
                }
            } catch (err) {
                showToast('Gagal Mengirim Pesan', err.message || 'Periksa koneksi internet atau server Laravel Anda.', 'error');
            } finally {
                setSubmitLoading(false);
            }
        });
    }

    // =========================================================================
    // 11. INISIALISASI SAAT HALAMAN SELESAI DIMUAT
    // =========================================================================

    window.PortfolioAPI = {
        loadProfile,
        loadSkills,
        loadExperiences,
        loadCertificates,
        loadProjects,
        loadGithubProfile,
        showToast,
    };

    document.addEventListener('DOMContentLoaded', () => {
        bindSkillTabs();
        bindProjectFilters();
        initContactForm();

        // Menarik semua endpoint secara asynchronous paralel
        Promise.allSettled([
            loadProfile(),
            loadSkills(),
            loadExperiences(),
            loadCertificates(),
            loadProjects(),
            loadGithubProfile(),
        ]);
    });
})();

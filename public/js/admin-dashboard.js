/**
 * ============================================================================
 * Praktikum Pemrograman Web 2 - Latihan 7 (INT-2)
 * Logika Dashboard Admin CRUD & Manajemen Token Sanctum
 * ============================================================================
 */

(function () {
    'use strict';

    const TOKEN_KEY = 'admin_token';
    const USER_KEY = 'admin_user';

    const state = {
        token: localStorage.getItem(TOKEN_KEY) || null,
        projects: [],
        skills: [],
        messages: [],
        activeTab: 'projects',
        pendingDelete: null, // { type: 'project'|'skill'|'message', id: number, label: string }
    };

    // =========================================================================
    // 1. HELPER SANITASI, API FETCH DENGAN TOKEN, DAN TOAST
    // =========================================================================

    function escapeHTML(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function slugify(text) {
        return String(text || '')
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    }

    function showToast(title, message, type = 'success') {
        const container = document.getElementById('admin-toast-container');
        if (!container) return;

        const colors = {
            success: 'border-emerald-500/50 text-emerald-400',
            error: 'border-rose-500/50 text-rose-400',
            warning: 'border-amber-500/50 text-amber-400',
        };
        const cls = colors[type] || colors.success;

        const toast = document.createElement('div');
        toast.className = `pointer-events-auto w-80 bg-slate-900/95 border ${cls} shadow-2xl rounded-2xl px-4 py-3 flex items-start justify-between gap-3 backdrop-blur-xl transition-all duration-300`;
        toast.innerHTML = `
            <div>
                <p class="text-xs font-bold text-white">${escapeHTML(title)}</p>
                <p class="text-xs text-slate-300 mt-0.5">${escapeHTML(message)}</p>
            </div>
            <button type="button" class="text-slate-400 hover:text-white text-base leading-none">&times;</button>
        `;
        toast.querySelector('button').addEventListener('click', () => toast.remove());
        container.appendChild(toast);
        setTimeout(() => toast.remove(), 4500);
    }

    /**
     * Wrapper fetch terautentikasi dengan Bearer Token Sanctum.
     */
    async function authFetch(url, options = {}) {
        const headers = Object.assign(
            {
                'Accept': 'application/json',
                'Authorization': `Bearer ${state.token}`,
            },
            options.headers || {}
        );

        if (options.body && !(options.body instanceof FormData)) {
            headers['Content-Type'] = 'application/json';
        }

        const response = await fetch(url, { ...options, headers });

        if (response.status === 401) {
            localStorage.removeItem(TOKEN_KEY);
            localStorage.removeItem(USER_KEY);
            window.location.href = '/admin/login';
            throw new Error('Sesi berakhir. Silakan login kembali.');
        }

        return response;
    }

    function openModal(id) {
        const el = document.getElementById(id);
        if (el) el.classList.remove('hidden');
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        if (el) el.classList.add('hidden');
    }

    // =========================================================================
    // 2. VERIFIKASI SESI & LOGOUT
    // =========================================================================

    async function verifyAuth() {
        if (!state.token) {
            window.location.href = '/admin/login';
            return false;
        }

        try {
            const res = await authFetch('/api/me');
            const result = await res.json();
            if (!res.ok || !result.success) {
                throw new Error('Token tidak valid');
            }

            const nameEl = document.getElementById('admin-user-name');
            const emailEl = document.getElementById('admin-user-email');
            if (nameEl) nameEl.textContent = result.data.name || 'Admin';
            if (emailEl) emailEl.textContent = result.data.email || '';

            const overlay = document.getElementById('auth-loading-screen');
            if (overlay) overlay.classList.add('hidden');
            return true;
        } catch (err) {
            localStorage.removeItem(TOKEN_KEY);
            localStorage.removeItem(USER_KEY);
            window.location.href = '/admin/login';
            return false;
        }
    }

    async function handleLogout() {
        const btn = document.getElementById('logout-btn');
        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Keluar...';
        }

        try {
            await authFetch('/api/logout', { method: 'POST' });
        } catch (err) {
            // Tetap hapus token lokal meskipun request gagal
        } finally {
            localStorage.removeItem(TOKEN_KEY);
            localStorage.removeItem(USER_KEY);
            window.location.href = '/admin/login';
        }
    }

    // =========================================================================
    // 3. LOAD DATA & RENDER TABEL (PROJECTS, SKILLS, MESSAGES)
    // =========================================================================

    function updateCounters() {
        const pEl = document.getElementById('count-projects');
        const sEl = document.getElementById('count-skills');
        const mEl = document.getElementById('count-messages');
        const uEl = document.getElementById('count-unread');

        if (pEl) pEl.textContent = state.projects.length;
        if (sEl) sEl.textContent = state.skills.length;
        if (mEl) mEl.textContent = state.messages.length;
        if (uEl) {
            const unread = state.messages.filter((m) => !m.is_read).length;
            uEl.textContent = `${unread} belum dibaca`;
        }
    }

    async function fetchAllData() {
        await Promise.all([loadSkills(), loadProjects(), loadMessages()]);
        updateCounters();
    }

    async function loadSkills() {
        const tbody = document.getElementById('admin-skills-tbody');
        try {
            const res = await fetch('/api/skills', { headers: { Accept: 'application/json' } });
            const result = await res.json();
            state.skills = Array.isArray(result.data) ? result.data : [];
            renderSkillsTable();
            renderSkillCheckboxes();
        } catch (err) {
            if (tbody) tbody.innerHTML = '<tr><td colspan="5" class="py-8 text-center text-rose-400 text-xs">Gagal memuat data keahlian.</td></tr>';
        }
    }

    async function loadProjects() {
        const tbody = document.getElementById('admin-projects-tbody');
        try {
            const res = await fetch('/api/projects', { headers: { Accept: 'application/json' } });
            const result = await res.json();
            state.projects = Array.isArray(result.data) ? result.data : [];
            renderProjectsTable();
        } catch (err) {
            if (tbody) tbody.innerHTML = '<tr><td colspan="4" class="py-8 text-center text-rose-400 text-xs">Gagal memuat data proyek.</td></tr>';
        }
    }

    async function loadMessages() {
        const tbody = document.getElementById('admin-messages-tbody');
        try {
            const res = await authFetch('/api/portfolio/messages');
            const result = await res.json();
            state.messages = Array.isArray(result.data) ? result.data : [];
            renderMessagesTable();
        } catch (err) {
            if (tbody) tbody.innerHTML = '<tr><td colspan="4" class="py-8 text-center text-rose-400 text-xs">Gagal memuat pesan masuk.</td></tr>';
        }
    }

    function renderProjectsTable() {
        const tbody = document.getElementById('admin-projects-tbody');
        if (!tbody) return;

        if (state.projects.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="py-10 text-center text-slate-500 text-xs">Belum ada proyek portofolio. Klik "+ Tambah Proyek" untuk memulai.</td></tr>';
            return;
        }

        tbody.innerHTML = state.projects.map((p) => {
            const skillBadges = Array.isArray(p.skills) && p.skills.length > 0
                ? p.skills.map((s) => `<span class="inline-block text-[11px] bg-slate-800 text-sky-300 border border-slate-700 px-2 py-0.5 rounded-md mr-1 mb-1">${escapeHTML(s.name)}</span>`).join('')
                : '<span class="text-xs text-slate-500">-</span>';

            const featuredBadge = p.is_featured
                ? '<span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-amber-500/15 text-amber-300 border border-amber-500/30">★ Unggulan</span>'
                : '<span class="text-[11px] px-2.5 py-1 rounded-full bg-slate-800 text-slate-400 border border-slate-700">Reguler</span>';

            return `
                <tr class="hover:bg-slate-800/40 transition-colors">
                    <td class="py-4 px-5">
                        <p class="font-bold text-white">${escapeHTML(p.title)}</p>
                        <p class="text-xs text-slate-400 font-mono mt-0.5">/${escapeHTML(p.slug)}</p>
                    </td>
                    <td class="py-4 px-5 max-w-xs">${skillBadges}</td>
                    <td class="py-4 px-5">${featuredBadge}</td>
                    <td class="py-4 px-5 text-right whitespace-nowrap space-x-2">
                        <button type="button" data-edit-project="${p.id}" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-blue-600 text-xs font-semibold text-slate-200 hover:text-white border border-slate-700 transition-colors">Edit</button>
                        <button type="button" data-delete-type="project" data-delete-id="${p.id}" data-delete-label="${escapeHTML(p.title)}" class="px-3 py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-600 text-xs font-semibold text-rose-400 hover:text-white border border-rose-500/30 transition-colors">Hapus</button>
                    </td>
                </tr>
            `;
        }).join('');

        tbody.querySelectorAll('[data-edit-project]').forEach((btn) => {
            btn.addEventListener('click', () => openEditProjectModal(Number(btn.getAttribute('data-edit-project'))));
        });
        bindDeleteButtons(tbody);
    }

    function renderSkillsTable() {
        const tbody = document.getElementById('admin-skills-tbody');
        if (!tbody) return;

        if (state.skills.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="py-10 text-center text-slate-500 text-xs">Belum ada keahlian terdaftar.</td></tr>';
            return;
        }

        tbody.innerHTML = state.skills.map((s) => `
            <tr class="hover:bg-slate-800/40 transition-colors">
                <td class="py-3.5 px-5 font-bold text-white">${escapeHTML(s.name)}</td>
                <td class="py-3.5 px-5">
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-blue-500/15 text-sky-300 border border-blue-500/30">${escapeHTML(s.category)}</span>
                </td>
                <td class="py-3.5 px-5 text-xs text-slate-300">${escapeHTML(s.level || '-')}</td>
                <td class="py-3.5 px-5 text-xs font-mono text-slate-400">${escapeHTML(s.icon || '-')}</td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-2">
                    <button type="button" data-edit-skill="${s.id}" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-sky-600 text-xs font-semibold text-slate-200 hover:text-white border border-slate-700 transition-colors">Edit</button>
                    <button type="button" data-delete-type="skill" data-delete-id="${s.id}" data-delete-label="${escapeHTML(s.name)}" class="px-3 py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-600 text-xs font-semibold text-rose-400 hover:text-white border border-rose-500/30 transition-colors">Hapus</button>
                </td>
            </tr>
        `).join('');

        tbody.querySelectorAll('[data-edit-skill]').forEach((btn) => {
            btn.addEventListener('click', () => openEditSkillModal(Number(btn.getAttribute('data-edit-skill'))));
        });
        bindDeleteButtons(tbody);
    }

    function renderMessagesTable() {
        const tbody = document.getElementById('admin-messages-tbody');
        if (!tbody) return;

        if (state.messages.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="py-10 text-center text-slate-500 text-xs">Belum ada pesan masuk dari pengunjung.</td></tr>';
            return;
        }

        tbody.innerHTML = state.messages.map((m) => {
            const statusBadge = m.is_read
                ? '<span class="text-[11px] px-2.5 py-1 rounded-full bg-slate-800 text-slate-400 border border-slate-700">Sudah Dibaca</span>'
                : '<span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">Baru</span>';

            const markReadBtn = !m.is_read
                ? `<button type="button" data-read-message="${m.id}" class="px-3 py-1.5 rounded-lg bg-emerald-500/15 hover:bg-emerald-600 text-xs font-semibold text-emerald-400 hover:text-white border border-emerald-500/30 transition-colors">Tandai Dibaca</button>`
                : '';

            return `
                <tr class="hover:bg-slate-800/40 transition-colors">
                    <td class="py-4 px-5 align-top">
                        <p class="font-bold text-white">${escapeHTML(m.sender_name)}</p>
                        <p class="text-xs text-sky-400">${escapeHTML(m.sender_email)}</p>
                    </td>
                    <td class="py-4 px-5 max-w-md align-top">
                        <p class="text-xs font-bold text-slate-200 mb-1">${escapeHTML(m.subject || 'Tanpa Subjek')}</p>
                        <p class="text-xs text-slate-400 leading-relaxed">${escapeHTML(m.body)}</p>
                    </td>
                    <td class="py-4 px-5 align-top">${statusBadge}</td>
                    <td class="py-4 px-5 text-right whitespace-nowrap align-top space-x-2">
                        ${markReadBtn}
                        <button type="button" data-delete-type="message" data-delete-id="${m.id}" data-delete-label="Pesan dari ${escapeHTML(m.sender_name)}" class="px-3 py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-600 text-xs font-semibold text-rose-400 hover:text-white border border-rose-500/30 transition-colors">Hapus</button>
                    </td>
                </tr>
            `;
        }).join('');

        tbody.querySelectorAll('[data-read-message]').forEach((btn) => {
            btn.addEventListener('click', () => markMessageAsRead(Number(btn.getAttribute('data-read-message'))));
        });
        bindDeleteButtons(tbody);
    }

    // =========================================================================
    // 4. FORM CRUD PROYEK (CREATE & UPDATE + PIVOT SKILLS)
    // =========================================================================

    function renderSkillCheckboxes(selectedIds = []) {
        const container = document.getElementById('project-skills-checkboxes');
        if (!container) return;

        if (state.skills.length === 0) {
            container.innerHTML = '<p class="text-xs text-slate-500 col-span-full">Belum ada keahlian tersedia.</p>';
            return;
        }

        container.innerHTML = state.skills.map((s) => {
            const checked = selectedIds.includes(s.id) ? 'checked' : '';
            return `
                <label class="flex items-center gap-2 text-xs text-slate-300 cursor-pointer p-1.5 rounded-lg hover:bg-slate-900">
                    <input type="checkbox" name="project_skill_ids" value="${s.id}" ${checked} class="w-3.5 h-3.5 rounded border-slate-700 bg-slate-900 text-blue-600">
                    <span class="truncate">${escapeHTML(s.name)}</span>
                </label>
            `;
        }).join('');
    }

    function clearFormFieldErrors(prefix, fields) {
        fields.forEach((f) => {
            const el = document.getElementById(`error-${prefix}-${f}`);
            if (el) {
                el.textContent = '';
                el.classList.add('hidden');
            }
        });
    }

    function showFormFieldErrors(prefix, errors) {
        if (!errors) return;
        Object.entries(errors).forEach(([field, msgs]) => {
            const el = document.getElementById(`error-${prefix}-${field}`);
            if (el && Array.isArray(msgs) && msgs.length > 0) {
                el.textContent = msgs[0];
                el.classList.remove('hidden');
            }
        });
    }

    function openAddProjectModal() {
        document.getElementById('project-modal-title').textContent = 'Tambah Proyek Baru';
        document.getElementById('project-form').reset();
        document.getElementById('project-id').value = '';
        clearFormFieldErrors('project', ['title', 'slug', 'summary', 'description', 'thumbnail_url', 'demo_url', 'github_url']);
        renderSkillCheckboxes([]);
        openModal('project-form-modal');
    }

    function openEditProjectModal(id) {
        const project = state.projects.find((p) => Number(p.id) === id);
        if (!project) return;

        document.getElementById('project-modal-title').textContent = 'Edit Proyek Portofolio';
        clearFormFieldErrors('project', ['title', 'slug', 'summary', 'description', 'thumbnail_url', 'demo_url', 'github_url']);

        document.getElementById('project-id').value = project.id;
        document.getElementById('project-title').value = project.title || '';
        document.getElementById('project-slug').value = project.slug || '';
        document.getElementById('project-summary').value = project.summary || '';
        document.getElementById('project-description').value = project.description || '';
        document.getElementById('project-thumbnail_url').value = project.thumbnail_url || '';
        document.getElementById('project-demo_url').value = project.demo_url || '';
        document.getElementById('project-github_url').value = project.github_url || '';
        document.getElementById('project-is_featured').checked = Boolean(project.is_featured);

        const selectedIds = Array.isArray(project.skills) ? project.skills.map((s) => s.id) : [];
        renderSkillCheckboxes(selectedIds);
        openModal('project-form-modal');
    }

    async function handleProjectFormSubmit(e) {
        e.preventDefault();
        clearFormFieldErrors('project', ['title', 'slug', 'summary', 'description', 'thumbnail_url', 'demo_url', 'github_url']);

        const id = document.getElementById('project-id').value;
        const isEdit = Boolean(id);
        const saveBtn = document.getElementById('project-save-btn');
        saveBtn.disabled = true;
        saveBtn.textContent = 'Menyimpan...';

        const selectedSkillIds = Array.from(
            document.querySelectorAll('input[name="project_skill_ids"]:checked')
        ).map((cb) => Number(cb.value));

        const payload = {
            title: document.getElementById('project-title').value,
            slug: document.getElementById('project-slug').value,
            summary: document.getElementById('project-summary').value,
            description: document.getElementById('project-description').value,
            thumbnail_url: document.getElementById('project-thumbnail_url').value || null,
            demo_url: document.getElementById('project-demo_url').value || null,
            github_url: document.getElementById('project-github_url').value || null,
            is_featured: document.getElementById('project-is_featured').checked,
            skill_ids: selectedSkillIds,
        };

        try {
            const url = isEdit ? `/api/projects/${id}` : '/api/projects';
            const method = isEdit ? 'PUT' : 'POST';

            const res = await authFetch(url, {
                method,
                body: JSON.stringify(payload),
            });
            const result = await res.json().catch(() => ({}));

            if (res.ok && result.success) {
                closeModal('project-form-modal');
                showToast('Berhasil!', result.message || 'Data proyek tersimpan.', 'success');
                await loadProjects();
                updateCounters();
            } else if (res.status === 422) {
                showFormFieldErrors('project', result.errors);
                showToast('Validasi Gagal', result.message || 'Periksa kembali isian proyek.', 'warning');
            } else {
                showToast('Gagal', result.message || 'Terjadi kesalahan saat menyimpan proyek.', 'error');
            }
        } catch (err) {
            showToast('Error', err.message, 'error');
        } finally {
            saveBtn.disabled = false;
            saveBtn.textContent = 'Simpan Proyek';
        }
    }

    // =========================================================================
    // 5. FORM CRUD KEAHLIAN (CREATE & UPDATE)
    // =========================================================================

    function openAddSkillModal() {
        document.getElementById('skill-modal-title').textContent = 'Tambah Keahlian Baru';
        document.getElementById('skill-form').reset();
        document.getElementById('skill-id').value = '';
        clearFormFieldErrors('skill', ['name', 'category']);
        openModal('skill-form-modal');
    }

    function openEditSkillModal(id) {
        const skill = state.skills.find((s) => Number(s.id) === id);
        if (!skill) return;

        document.getElementById('skill-modal-title').textContent = 'Edit Keahlian';
        clearFormFieldErrors('skill', ['name', 'category']);

        document.getElementById('skill-id').value = skill.id;
        document.getElementById('skill-name').value = skill.name || '';
        document.getElementById('skill-category').value = skill.category || 'Frontend';
        document.getElementById('skill-level').value = skill.level || 'Advanced';
        document.getElementById('skill-icon').value = skill.icon || '';
        openModal('skill-form-modal');
    }

    async function handleSkillFormSubmit(e) {
        e.preventDefault();
        clearFormFieldErrors('skill', ['name', 'category']);

        const id = document.getElementById('skill-id').value;
        const isEdit = Boolean(id);
        const saveBtn = document.getElementById('skill-save-btn');
        saveBtn.disabled = true;
        saveBtn.textContent = 'Menyimpan...';

        const payload = {
            name: document.getElementById('skill-name').value,
            category: document.getElementById('skill-category').value,
            level: document.getElementById('skill-level').value,
            icon: document.getElementById('skill-icon').value || null,
        };

        try {
            const url = isEdit ? `/api/skills/${id}` : '/api/skills';
            const method = isEdit ? 'PUT' : 'POST';

            const res = await authFetch(url, {
                method,
                body: JSON.stringify(payload),
            });
            const result = await res.json().catch(() => ({}));

            if (res.ok && result.success) {
                closeModal('skill-form-modal');
                showToast('Berhasil!', result.message || 'Data keahlian tersimpan.', 'success');
                await Promise.all([loadSkills(), loadProjects()]);
                updateCounters();
            } else if (res.status === 422) {
                showFormFieldErrors('skill', result.errors);
                showToast('Validasi Gagal', result.message || 'Periksa isian keahlian.', 'warning');
            } else {
                showToast('Gagal', result.message || 'Gagal menyimpan keahlian.', 'error');
            }
        } catch (err) {
            showToast('Error', err.message, 'error');
        } finally {
            saveBtn.disabled = false;
            saveBtn.textContent = 'Simpan Keahlian';
        }
    }

    // =========================================================================
    // 6. AKSI PESAN & MODAL DIALOG KONFIRMASI HAPUS AMAN
    // =========================================================================

    async function markMessageAsRead(id) {
        try {
            const res = await authFetch(`/api/portfolio/messages/${id}/read`, { method: 'PATCH' });
            const result = await res.json();
            if (res.ok && result.success) {
                showToast('Diperbarui', 'Pesan ditandai sudah dibaca.', 'success');
                await loadMessages();
                updateCounters();
            }
        } catch (err) {
            showToast('Error', err.message, 'error');
        }
    }

    function bindDeleteButtons(scope) {
        scope.querySelectorAll('[data-delete-id]').forEach((btn) => {
            btn.addEventListener('click', () => {
                state.pendingDelete = {
                    type: btn.getAttribute('data-delete-type'),
                    id: Number(btn.getAttribute('data-delete-id')),
                    label: btn.getAttribute('data-delete-label'),
                };
                document.getElementById('delete-confirm-message').textContent =
                    `Apakah Anda yakin ingin menghapus "${state.pendingDelete.label}" secara permanen? Tindakan ini tidak dapat dibatalkan.`;
                openModal('delete-confirm-modal');
            });
        });
    }

    async function executePendingDelete() {
        if (!state.pendingDelete) return;

        const { type, id } = state.pendingDelete;
        const confirmBtn = document.getElementById('confirm-delete-btn');
        confirmBtn.disabled = true;
        confirmBtn.textContent = 'Menghapus...';

        const endpoints = {
            project: `/api/projects/${id}`,
            skill: `/api/skills/${id}`,
            message: `/api/portfolio/messages/${id}`,
        };

        try {
            const res = await authFetch(endpoints[type], { method: 'DELETE' });
            const result = await res.json().catch(() => ({}));

            if (res.ok && result.success) {
                closeModal('delete-confirm-modal');
                showToast('Terhapus', result.message || 'Item berhasil dihapus.', 'success');
                await fetchAllData();
            } else {
                showToast('Gagal Menghapus', result.message || 'Tidak dapat menghapus item.', 'error');
            }
        } catch (err) {
            showToast('Error', err.message, 'error');
        } finally {
            confirmBtn.disabled = false;
            confirmBtn.textContent = 'Ya, Hapus Permanen';
            state.pendingDelete = null;
        }
    }

    // =========================================================================
    // 7. NAVIGASI TAB & INISIALISASI EVENT
    // =========================================================================

    function switchTab(tab) {
        state.activeTab = tab;

        document.querySelectorAll('[data-admin-tab]').forEach((btn) => {
            const active = btn.getAttribute('data-admin-tab') === tab;
            btn.className = active
                ? 'px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-blue-600 text-white shadow-lg transition-all'
                : 'px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold bg-slate-900 text-slate-400 hover:text-white border border-slate-800 transition-all';
        });

        ['projects', 'skills', 'messages'].forEach((name) => {
            const panel = document.getElementById(`panel-${name}`);
            if (panel) panel.classList.toggle('hidden', name !== tab);
        });

        document.getElementById('btn-add-project')?.classList.toggle('hidden', tab !== 'projects');
        document.getElementById('btn-add-skill')?.classList.toggle('hidden', tab !== 'skills');
    }

    document.addEventListener('DOMContentLoaded', async () => {
        const isAuthenticated = await verifyAuth();
        if (!isAuthenticated) return;

        await fetchAllData();

        // Tab switcher
        document.querySelectorAll('[data-admin-tab]').forEach((btn) => {
            btn.addEventListener('click', () => switchTab(btn.getAttribute('data-admin-tab')));
        });

        // Tombol buka modal tambah
        document.getElementById('btn-add-project')?.addEventListener('click', openAddProjectModal);
        document.getElementById('btn-add-skill')?.addEventListener('click', openAddSkillModal);

        // Tombol tutup modal
        document.querySelectorAll('[data-close-modal]').forEach((btn) => {
            btn.addEventListener('click', () => closeModal(btn.getAttribute('data-close-modal')));
        });

        // Auto-slug saat mengetik judul proyek baru
        const titleInput = document.getElementById('project-title');
        const slugInput = document.getElementById('project-slug');
        if (titleInput && slugInput) {
            titleInput.addEventListener('input', () => {
                if (!document.getElementById('project-id').value) {
                    slugInput.value = slugify(titleInput.value);
                }
            });
        }

        // Form submit listeners
        document.getElementById('project-form')?.addEventListener('submit', handleProjectFormSubmit);
        document.getElementById('skill-form')?.addEventListener('submit', handleSkillFormSubmit);
        document.getElementById('confirm-delete-btn')?.addEventListener('click', executePendingDelete);
        document.getElementById('logout-btn')?.addEventListener('click', handleLogout);
    });
})();

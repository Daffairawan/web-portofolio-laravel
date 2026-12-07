/**
 * ============================================================================
 * Praktikum Pemrograman Web 2 - Latihan 7 (INT-2)
 * Autentikasi Admin Berbasis Token (Laravel Sanctum & localStorage)
 * ============================================================================
 */

(function () {
    'use strict';

    const TOKEN_KEY = 'admin_token';
    const USER_KEY = 'admin_user';

    async function checkExistingSession() {
        const token = localStorage.getItem(TOKEN_KEY);
        if (!token) return;

        try {
            const response = await fetch('/api/me', {
                headers: {
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`,
                },
            });

            if (response.ok) {
                window.location.href = '/admin/dashboard';
            } else {
                localStorage.removeItem(TOKEN_KEY);
                localStorage.removeItem(USER_KEY);
            }
        } catch (err) {
            // Biarkan user tetap di halaman login jika gagal memeriksa sesi
        }
    }

    function clearErrors() {
        const alertBox = document.getElementById('login-alert');
        if (alertBox) alertBox.classList.add('hidden');

        ['email', 'password'].forEach((field) => {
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

    function showGlobalError(message) {
        const alertBox = document.getElementById('login-alert');
        const alertText = document.getElementById('login-alert-text');
        if (alertBox && alertText) {
            alertText.textContent = message;
            alertBox.classList.remove('hidden');
        }
    }

    function showFieldErrors(errors) {
        if (!errors || typeof errors !== 'object') return;
        Object.entries(errors).forEach(([field, msgs]) => {
            const input = document.getElementById(field);
            const errorEl = document.getElementById(`error-${field}`);
            if (input) {
                input.classList.remove('border-slate-700');
                input.classList.add('border-rose-500', 'ring-1', 'ring-rose-500');
            }
            if (errorEl && Array.isArray(msgs) && msgs.length > 0) {
                errorEl.textContent = msgs[0];
                errorEl.classList.remove('hidden');
            }
        });
    }

    function setLoading(isLoading) {
        const btn = document.getElementById('login-submit-btn');
        const spinner = document.getElementById('login-spinner');
        const text = document.getElementById('login-btn-text');
        if (!btn) return;

        btn.disabled = isLoading;
        if (isLoading) {
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            if (spinner) spinner.classList.remove('hidden');
            if (text) text.textContent = 'Memproses Login...';
        } else {
            btn.classList.remove('opacity-75', 'cursor-not-allowed');
            if (spinner) spinner.classList.add('hidden');
            if (text) text.textContent = 'Masuk ke Dashboard';
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        checkExistingSession();

        // Toggle visibility password
        const toggleBtn = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');
        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', () => {
                passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';
            });
        }

        // Isi otomatis kredensial demo
        const fillDemoBtn = document.getElementById('fill-demo-btn');
        if (fillDemoBtn) {
            fillDemoBtn.addEventListener('click', () => {
                document.getElementById('email').value = 'admin@portfolio.test';
                document.getElementById('password').value = 'password123';
                clearErrors();
            });
        }

        const form = document.getElementById('login-form');
        if (!form) return;

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearErrors();
            setLoading(true);

            const email = document.getElementById('email')?.value || '';
            const password = document.getElementById('password')?.value || '';

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ email, password }),
                });

                const result = await response.json().catch(() => ({}));

                if (response.ok && result.success && result.data?.token) {
                    localStorage.setItem(TOKEN_KEY, result.data.token);
                    localStorage.setItem(USER_KEY, JSON.stringify(result.data.user || {}));
                    window.location.href = '/admin/dashboard';
                } else if (response.status === 422) {
                    showFieldErrors(result.errors);
                } else if (response.status === 401) {
                    showGlobalError(result.message || 'Email atau kata sandi salah.');
                } else if (response.status === 429) {
                    showGlobalError('Terlalu banyak percobaan login. Silakan tunggu 1 menit.');
                } else {
                    showGlobalError(result.message || `Gagal login (HTTP ${response.status}).`);
                }
            } catch (err) {
                showGlobalError('Tidak dapat terhubung ke server API. Pastikan server Laravel aktif.');
            } finally {
                setLoading(false);
            }
        });
    });
})();

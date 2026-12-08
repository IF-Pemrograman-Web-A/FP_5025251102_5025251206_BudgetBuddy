/**
 * Helper autentikasi sisi browser untuk BudgetBuddy.
 * Dimuat di semua halaman lewat header.php:  <script src="assets/js/auth.js" defer></script>
 */

// Lokasi endpoint API. Ubah ke '' kalau users.php / login.php ada di root.
const API_BASE = '/Final-Project/api';
const TOKEN_KEY = 'bb_token';

/* ---------- Penyimpanan token ---------- */

const Auth = {
    getToken() {
        try { return localStorage.getItem(TOKEN_KEY); } catch { return null; }
    },
    setToken(token) {
        localStorage.setItem(TOKEN_KEY, token);
    },
    clear() {
        try { localStorage.removeItem(TOKEN_KEY); } catch { /* abaikan */ }
    },
};

/* ---------- Pembungkus fetch ---------- */

class ApiError extends Error {
    constructor(status, data) {
        super((data && data.error) || 'Terjadi kesalahan');
        this.status = status;
        this.fields = (data && data.fields) || {};
    }
}

/**
 * api('/users.php', { method: 'PUT', body: {...}, auth: true })
 * - body  : objek, otomatis dikirim sebagai JSON
 * - auth  : true -> menambahkan header Authorization: Bearer <token>
 * Melempar ApiError kalau status bukan 2xx.
 * Kalau request ber-auth mendapat 401 (token salah/kedaluwarsa/sudah logout),
 * token dihapus dan user diarahkan ke halaman sign-in.
 */
async function api(path, { method = 'GET', body, auth = false } = {}) {
    const headers = {};
    if (body !== undefined) headers['Content-Type'] = 'application/json';
    if (auth) headers['Authorization'] = 'Bearer ' + Auth.getToken();

    let res;
    try {
        res = await fetch(API_BASE + path, {
            method,
            headers,
            body: body !== undefined ? JSON.stringify(body) : undefined,
        });
    } catch {
        throw new ApiError(0, { error: 'Tidak dapat terhubung ke server' });
    }

    let data = {};
    try { data = await res.json(); } catch { /* respons bukan JSON */ }

    if (!res.ok) {
        if (res.status === 401 && auth) {
            Auth.clear();
            location.href = 'signin.php?expired=1';
        }
        throw new ApiError(res.status, data);
    }
    return data;
}

/* ---------- Fungsi per endpoint ---------- */

// POST /users.php
function signUp({ username, email, password }) {
    return api('/users.php', { method: 'POST', body: { username, email, password } });
}

// POST /login.php  -> simpan token, kembalikan data user
async function signIn(login, password) {
    const data = await api('/login.php', { method: 'POST', body: { login, password } });
    Auth.setToken(data.token);
    return data.user;
}

// GET /users.php
async function getCurrentUser() {
    return (await api('/users.php', { auth: true })).user;
}

// PUT /users.php  (fields: username, email, atau current_password + new_password)
async function updateProfile(fields) {
    const data = await api('/users.php', { method: 'PUT', body: fields, auth: true });
    if (data.token) Auth.setToken(data.token); // ganti password -> token baru
    return data.user;
}

// POST /logout.php
async function signOut() {
    try { await api('/logout.php', { method: 'POST', auth: true }); } catch { /* tetap logout di sisi client */ }
    Auth.clear();
    location.href = 'signin.php';
}

// Untuk halaman yang butuh login. Panggil paling awal.
function requireLogin() {
    if (!Auth.getToken()) {
        location.replace('signin.php');
        return false;
    }
    return true;
}

/* ---------- Helper form ---------- */

function clearFormErrors(form) {
    form.querySelectorAll('.field-error').forEach((el) => { el.textContent = ''; });
    form.querySelectorAll('[aria-invalid]').forEach((el) => el.removeAttribute('aria-invalid'));
    const box = form.querySelector('.form-error');
    if (box) box.textContent = '';
}

function showFormErrors(form, err) {
    const box = form.querySelector('.form-error');
    if (box) box.textContent = err.message || 'Terjadi kesalahan';

    Object.entries(err.fields || {}).forEach(([name, message]) => {
        const slot = form.querySelector(`[data-error-for="${name}"]`);
        const input = form.querySelector(`[name="${name}"]`);
        if (slot) slot.textContent = message;
        if (input) input.setAttribute('aria-invalid', 'true');
    });
}

/**
 * Pasang handler submit: tombol dinonaktifkan selama request, error ditampilkan di form.
 * onSubmit menerima objek { namaInput: nilai } dan boleh melempar ApiError.
 */
function bindForm(form, onSubmit) {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearFormErrors(form);
        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;
        try {
            await onSubmit(Object.fromEntries(new FormData(form)));
        } catch (err) {
            showFormErrors(form, err instanceof ApiError ? err : new ApiError(0, { error: 'Terjadi kesalahan' }));
        } finally {
            button.disabled = false;
        }
    });
}

/* ---------- Area user di navbar ---------- */

// Mengisi <div id="auth-area"> : "Halo, budi | Keluar" atau tautan Masuk / Daftar
async function renderAuthArea() {
    const area = document.getElementById('auth-area');
    if (!area) return;
    area.textContent = '';

    const link = (href, text) => {
        const a = document.createElement('a');
        a.href = href;
        a.textContent = text;
        return a;
    };

    if (!Auth.getToken()) {
        area.append(link('signin.php', 'Masuk'), ' ', link('signup.php', 'Daftar'));
        return;
    }

    try {
        const user = await getCurrentUser();
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = 'Keluar';
        button.addEventListener('click', signOut);

        area.append('Halo, ', link('profile.php', user.username), ' ', button);
    } catch {
        // 401 sudah ditangani api(); error lain (server mati) dibiarkan kosong
    }
}

document.addEventListener('DOMContentLoaded', renderAuthArea);
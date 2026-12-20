<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Transactions';
$currentPage = 'transactions';

include __DIR__ . '/includes/header.php';
?>

<h2 style="text-align: center">Transactions</h2>

<form id="transaction-form" class="auth-form page-form">
    <h3 id="form-title" style="margin-top: 0;">Tambah Transaksi</h3>
    <p id="transaction-error" class="form-error" role="alert"></p>
    <p id="transaction-info" class="form-info" hidden></p>

    <input type="hidden" id="tx-id" name="id" value="">

    <div class="form-row">
        <label for="tx-amount">Jumlah (Rp)</label>
        <input id="tx-amount" name="amount" type="number" min="1" step="any" required>
    </div>

    <div class="form-row">
        <label for="tx-date">Tanggal</label>
        <input id="tx-date" name="transactions_date" type="date" required>
    </div>

    <div class="form-row">
        <label for="tx-category">Pilih kategori</label>
        <select id="tx-category" name="category_id" required>
            <option value="" disabled selected>Pilih kategori</option>
        </select>
    </div>

    <div class="form-row">
        <label for="tx-wallet">Pilih wallet</label>
        <select id="tx-wallet" name="wallet_id" required>
            <option value="" disabled selected>Pilih wallet</option>
        </select>
    </div>

    <div class="form-row">
        <label for="tx-note">Catatan</label>
        <input id="tx-note" name="note" type="text" placeholder="Contoh: Makan siang" required>
    </div>

    <div class="form-row">
        <label for="tx-image">Foto transaksi (opsional)</label>
        <input
            id="tx-image"
            name="image"
            type="file"
            accept="image/*"
            capture="environment"
        >
        <small id="tx-image-hint" hidden>Kosongkan jika tidak ingin mengganti foto.</small>
        <img id="tx-image-preview" alt="Pratinjau foto transaksi" hidden
            style="max-width: 220px; margin-top: 10px; border-radius: 8px;">
    </div>

    <div class="form-row">
        <button type="button" id="open-camera-btn">Buka kamera</button>

        <div id="camera-box" hidden>
            <video id="camera-preview" autoplay playsinline
                style="display: block; width: 100%; max-width: 360px; border-radius: 8px;">
            </video>
            <button type="button" id="take-photo-btn">Ambil foto</button>
            <button type="button" id="close-camera-btn">Tutup kamera</button>
        </div>

        <canvas id="camera-canvas" hidden></canvas>
    </div>

    <div style="display: flex; gap: 10px;">
        <button type="submit" id="tx-submit-btn">Tambah Transaksi</button>
        <button type="button" id="tx-cancel-btn" hidden style="padding: 10px 16px; border-radius: 8px; border: 1px solid var(--border-color); background: transparent; color: var(--text-primary); cursor: pointer;">
            Batal Edit
        </button>
    </div>
</form>

<h3>Daftar Transaksi</h3>
<ul id="transaction-list" style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 10px;"></ul>

<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!requireLogin()) return;

    const TRANSACTIONS_URL = (typeof API_BASE !== 'undefined' && API_BASE)
        ? `${API_BASE.replace(/\/+$/, '')}/transactions.php`
        : new URL('api/transactions.php', window.location.href).href;

    const form = document.getElementById('transaction-form');
    const formTitle = document.getElementById('form-title');
    const idInput = document.getElementById('tx-id');
    const amountInput = document.getElementById('tx-amount');
    const dateInput = document.getElementById('tx-date');
    const categoryInput = document.getElementById('tx-category');
    const walletInput = document.getElementById('tx-wallet');
    const noteInput = document.getElementById('tx-note');
    const submitBtn = document.getElementById('tx-submit-btn');
    const cancelBtn = document.getElementById('tx-cancel-btn');
    const errorBox = document.getElementById('transaction-error');
    const infoBox = document.getElementById('transaction-info');
    const list = document.getElementById('transaction-list');
    const imageInput = document.getElementById('tx-image');
    const imageHint = document.getElementById('tx-image-hint');
    const imagePreview = document.getElementById('tx-image-preview');
    const openCameraBtn = document.getElementById('open-camera-btn');
    const takePhotoBtn = document.getElementById('take-photo-btn');
    const closeCameraBtn = document.getElementById('close-camera-btn');
    const cameraBox = document.getElementById('camera-box');
    const cameraPreview = document.getElementById('camera-preview');
    const cameraCanvas = document.getElementById('camera-canvas');

    let cameraStream = null;
    let previewObjectUrl = null;

    function formatRp(value) {
        const num = Number(value) || 0;
        const abs = Math.abs(num).toLocaleString('id-ID');
        return num < 0 ? `-Rp ${abs}` : `Rp ${abs}`;
    }

    function appendError(message) {
        if (!message) return;
        errorBox.textContent = errorBox.textContent
            ? `${errorBox.textContent} ${message}`
            : message;
    }

    function clearImagePreview() {
        if (previewObjectUrl) {
            URL.revokeObjectURL(previewObjectUrl);
            previewObjectUrl = null;
        }
        imagePreview.hidden = true;
        imagePreview.removeAttribute('src');
    }

    function stopCamera() {
        if (cameraStream) {
            cameraStream.getTracks().forEach((track) => track.stop());
            cameraStream = null;
        }
        cameraPreview.srcObject = null;
        cameraBox.hidden = true;
    }

    imageInput.addEventListener('change', () => {
        const file = imageInput.files[0];

        if (!file) {
            clearImagePreview();
            return;
        }

        if (!file.type.startsWith('image/')) {
            errorBox.textContent = 'Pilih file gambar.';
            imageInput.value = '';
            clearImagePreview();
            return;
        }

        clearImagePreview();
        previewObjectUrl = URL.createObjectURL(file);
        imagePreview.src = previewObjectUrl;
        imagePreview.hidden = false;
    });

    function setMode(editing) {
        formTitle.textContent = editing ? 'Edit Transaksi' : 'Tambah Transaksi';
        submitBtn.textContent = editing ? 'Update Transaksi' : 'Tambah Transaksi';
        cancelBtn.hidden = !editing;
        imageHint.hidden = !editing;
    }

    function resetForm() {
        idInput.value = '';
        form.reset();
        clearImagePreview();
        stopCamera();
        setMode(false);
    }

    function showInfo(msg) {
        infoBox.textContent = msg;
        infoBox.hidden = !msg;
    }

    function startEdit(t) {
        errorBox.textContent = '';
        showInfo('');
        idInput.value = t.id;
        amountInput.value = t.amount;
        dateInput.value = t.transactions_date || '';
        categoryInput.value = t.category_id ?? '';
        walletInput.value = t.wallet_id ?? '';
        noteInput.value = t.note || '';
        imageInput.value = '';
        clearImagePreview();
        stopCamera();
        setMode(true);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    async function loadTransactions() {
        list.innerHTML = '';

        try {
            const data = await api('/transactions.php', { auth: true });
            const transactions = data.transactions || [];

            if (transactions.length === 0) {
                list.innerHTML = '<li style="color: var(--text-muted);">Belum ada transaksi.</li>';
                return;
            }

            transactions.forEach((t) => {
                const li = document.createElement('li');
                li.style.cssText = 'display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 12px 16px; background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: 10px;';

                const info = document.createElement('div');
                const title = document.createElement('strong');
                title.textContent = t.note || '(Tanpa catatan)';

                const meta = [t.transactions_date || '-', t.category || '-', t.wallet || '-'].join(' • ');
                const detail = document.createElement('small');
                detail.style.color = 'var(--text-muted)';
                detail.textContent = meta;

                const amountSpan = document.createElement('small');
                const prefix = t.type === 'income' ? '+' : t.type === 'expense' ? '-' : '';
                if (t.type === 'income') amountSpan.className = 'text-income';
                else if (t.type === 'expense') amountSpan.className = 'text-expense';
                amountSpan.style.fontWeight = '600';
                amountSpan.textContent = ` • ${prefix}${formatRp(t.amount)}`;

                info.append(title, document.createElement('br'), detail, amountSpan);

                const actions = document.createElement('div');
                actions.style.cssText = 'display: flex; gap: 8px; flex-shrink: 0;';

                const editBtn = document.createElement('button');
                editBtn.type = 'button';
                editBtn.textContent = 'Edit';
                editBtn.style.cssText = 'padding: 6px 12px; border-radius: 6px; border: 1px solid var(--border-color); background: transparent; color: var(--text-primary); cursor: pointer;';
                editBtn.addEventListener('click', () => startEdit(t));

                const deleteBtn = document.createElement('button');
                deleteBtn.type = 'button';
                deleteBtn.textContent = 'Hapus';
                deleteBtn.style.cssText = 'padding: 6px 12px; border-radius: 6px; border: none; background: #dc2626; color: #fff; cursor: pointer;';
                deleteBtn.addEventListener('click', async () => {
                    if (!confirm('Yakin hapus transaksi ini?')) return;
                    errorBox.textContent = '';
                    showInfo('');
                    try {
                        await api('/transactions.php', {
                            method: 'DELETE',
                            body: { id: Number(t.id) },
                            auth: true,
                        });
                        if (idInput.value === String(t.id)) resetForm();
                        showInfo('Transaksi berhasil dihapus.');
                        await Promise.all([loadWallets(), loadTransactions()]);
                    } catch (err) {
                        errorBox.textContent = err.message || 'Gagal menghapus transaksi.';
                    }
                });

                actions.append(editBtn, deleteBtn);
                li.append(info, actions);
                list.appendChild(li);
            });
        } catch (err) {
            appendError(err.message || 'Transaksi gagal dimuat.');
        }
    }

    async function loadCategories() {
        const previousValue = categoryInput.value;
        categoryInput.innerHTML = '<option value="" disabled selected>Pilih kategori</option>';

        try {
            const data = await api('/categories.php', { auth: true });
            const categories = data.categories || [];

            categories.forEach((c) => {
                const option = document.createElement('option');
                option.value = c.id;
                option.textContent = `${c.category} (${c.type})`;
                categoryInput.appendChild(option);
            });

            if (previousValue && categories.some((c) => String(c.id) === previousValue)) {
                categoryInput.value = previousValue;
            }
        } catch (err) {
            appendError(err.message || 'Kategori gagal dimuat.');
        }
    }

    async function loadWallets() {
        const previousValue = walletInput.value;
        walletInput.innerHTML = '<option value="" disabled selected>Pilih wallet</option>';

        try {
            const data = await api('/wallets.php', { auth: true });
            const wallets = data.wallets || [];

            wallets.forEach((w) => {
                const option = document.createElement('option');
                option.value = w.id;
                option.textContent = `${w.wallet} (${formatRp(w.balance)})`;
                walletInput.appendChild(option);
            });

            if (previousValue && wallets.some((w) => String(w.id) === previousValue)) {
                walletInput.value = previousValue;
            }
        } catch (err) {
            appendError(err.message || 'Wallet gagal dimuat.');
        }
    }

    cancelBtn.addEventListener('click', resetForm);

    openCameraBtn.addEventListener('click', async () => {
        errorBox.textContent = '';

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            errorBox.textContent = 'Browser tidak mendukung akses kamera pada halaman ini. Gunakan upload foto.';
            return;
        }

        try {
            cameraStream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: 'environment' } },
                audio: false,
            });

            cameraPreview.srcObject = cameraStream;
            cameraBox.hidden = false;
        } catch {
            errorBox.textContent = 'Kamera tidak dapat dibuka. Izinkan akses kamera atau gunakan upload foto.';
        }
    });

    closeCameraBtn.addEventListener('click', stopCamera);

    takePhotoBtn.addEventListener('click', () => {
        if (!cameraPreview.videoWidth) {
            errorBox.textContent = 'Tunggu sampai preview kamera siap.';
            return;
        }

        cameraCanvas.width = cameraPreview.videoWidth;
        cameraCanvas.height = cameraPreview.videoHeight;

        const context = cameraCanvas.getContext('2d');
        context.drawImage(cameraPreview, 0, 0);

        cameraCanvas.toBlob((blob) => {
            if (!blob) {
                errorBox.textContent = 'Gagal mengambil foto.';
                return;
            }

            const photo = new File([blob], 'foto-transaksi.jpg', {
                type: 'image/jpeg',
            });

            const transfer = new DataTransfer();
            transfer.items.add(photo);
            imageInput.files = transfer.files;
            imageInput.dispatchEvent(new Event('change', { bubbles: true }));

            stopCamera();
        }, 'image/jpeg', 0.85);
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorBox.textContent = '';
        showInfo('');
        submitBtn.disabled = true;

        const isEditing = idInput.value !== '';
        const formData = new FormData(form);

        if (isEditing) {
            formData.append('_method', 'PUT');
        } else {
            formData.delete('id');
        }

        try {
            const response = await fetch(TRANSACTIONS_URL, {
                method: 'POST',
                headers: {
                    Authorization: `Bearer ${Auth.getToken()}`,
                },
                body: formData,
            });

            if (response.status === 401) {
                Auth.clear();
                location.href = 'sign-in.php?expired=1';
                return;
            }

            let result = {};
            try {
                result = await response.json();
            } catch {
                result = {};
            }

            if (!response.ok) {
                const fallback = isEditing
                    ? `Gagal memperbarui transaksi (HTTP ${response.status}).`
                    : `Gagal menyimpan transaksi (HTTP ${response.status}).`;
                throw new Error(result.error || result.message || fallback);
            }

            showInfo(isEditing ? 'Transaksi berhasil diperbarui.' : 'Transaksi berhasil disimpan.');
            resetForm();
            await Promise.all([loadWallets(), loadTransactions()]);
        } catch (err) {
            errorBox.textContent = err.message || 'Gagal menyimpan transaksi.';
        } finally {
            submitBtn.disabled = false;
        }
    });

    async function init() {
        errorBox.textContent = '';
        await Promise.all([loadWallets(), loadCategories()]);
        await loadTransactions();
    }

    init();
});
</script>

<?php
include __DIR__ . '/includes/footer.php';
?>

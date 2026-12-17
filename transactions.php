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
        <label for="tx-category">Category ID</label>
        <input id="tx-category" name="category_id" type="number" min="1" required>
    </div>

    <div class="form-row">
        <label for="tx-wallet">Wallet ID</label>
        <input id="tx-wallet" name="wallet_id" type="number" min="1" required>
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
    const imagePreview = document.getElementById('tx-image-preview');
    const openCameraBtn = document.getElementById('open-camera-btn');
    const takePhotoBtn = document.getElementById('take-photo-btn');
    const closeCameraBtn = document.getElementById('close-camera-btn');
    const cameraBox = document.getElementById('camera-box');
    const cameraPreview = document.getElementById('camera-preview');
    const cameraCanvas = document.getElementById('camera-canvas');

    let cameraStream = null;

    imageInput.addEventListener('change', () => {
        const file = imageInput.files[0];

        if (!file) {
            imagePreview.hidden = true;
            imagePreview.removeAttribute('src');
            return;
        }

        if (!file.type.startsWith('image/')) {
            errorBox.textContent = 'Pilih file gambar.';
            imageInput.value = '';
            imagePreview.hidden = true;
            return;
        }

        imagePreview.src = URL.createObjectURL(file);
        imagePreview.hidden = false;
    });

    function resetForm() {
        idInput.value = '';
        form.reset();
        formTitle.textContent = 'Tambah Transaksi';
        submitBtn.textContent = 'Tambah Transaksi';
        cancelBtn.hidden = true;
    }

    function showInfo(msg) {
        infoBox.textContent = msg;
        infoBox.hidden = !msg;
    }

    async function loadTransactions() {
        errorBox.textContent = '';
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
                li.style.cssText = 'display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: 10px;';

                const info = document.createElement('div');
                const note = t.note || '(Tanpa catatan)';
                const amount = Number(t.amount).toLocaleString('id-ID');
                info.innerHTML = `<strong>${note}</strong><br><small style="color: var(--text-muted);">${t.transactions_date || ''} • Rp ${amount}</small>`;

                const actions = document.createElement('div');
                actions.style.cssText = 'display: flex; gap: 8px;';

                const editBtn = document.createElement('button');
                editBtn.type = 'button';
                editBtn.textContent = 'Edit';
                editBtn.style.cssText = 'padding: 6px 12px; border-radius: 6px; border: 1px solid var(--border-color); background: transparent; color: var(--text-primary); cursor: pointer;';
                editBtn.addEventListener('click', () => {
                    idInput.value = t.id;
                    amountInput.value = t.amount;
                    dateInput.value = t.transactions_date || '';
                    categoryInput.value = t.category_id || '';
                    walletInput.value = t.wallet_id || '';
                    noteInput.value = t.note || '';
                    formTitle.textContent = 'Edit Transaksi';
                    submitBtn.textContent = 'Update Transaksi';
                    cancelBtn.hidden = false;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });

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
                        showInfo('Transaksi berhasil dihapus.');
                        await loadTransactions();
                    } catch (err) {
                        errorBox.textContent = err.message || 'Gagal menghapus transaksi.';
                    }
                });

                actions.append(editBtn, deleteBtn);
                li.append(info, actions);
                list.appendChild(li);
            });
        } catch (err) {
            errorBox.textContent = err.message || 'Transaksi gagal dimuat.';
        }
    }

    cancelBtn.addEventListener('click', resetForm);

    openCameraBtn.addEventListener('click', async () => {
        errorBox.textContent = '';

        try {
            cameraStream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: 'environment' } },
                audio: false
            });

            cameraPreview.srcObject = cameraStream;
            cameraBox.hidden = false;
        } catch (err) {
            errorBox.textContent =
                'Kamera tidak dapat dibuka. Izinkan akses kamera atau gunakan upload foto.';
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
                type: 'image/jpeg'
            });

            const transfer = new DataTransfer();
            transfer.items.add(photo);
            imageInput.files = transfer.files;
            imageInput.dispatchEvent(new Event('change', { bubbles: true }));

            stopCamera();
        }, 'image/jpeg', 0.85);
    });

    function stopCamera() {
        if (cameraStream) {
            cameraStream.getTracks().forEach((track) => track.stop());
            cameraStream = null;
        }

        cameraPreview.srcObject = null;
        cameraBox.hidden = true;
    }


    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorBox.textContent = '';
        showInfo('');
        submitBtn.disabled = true;

        const formData = new FormData(form);

        try {
            const response = await fetch('/api/transactions.php', {
                method: 'POST',
                headers: {
                    Authorization: `Bearer ${localStorage.getItem('token')}`
                },
                body: formData
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Gagal menyimpan transaksi.');
            }

            showInfo('Transaksi berhasil disimpan.');
            resetForm();
            await loadTransactions();
        } catch (err) {
            errorBox.textContent = err.message || 'Gagal menyimpan transaksi.';
        } finally {
            submitBtn.disabled = false;
        }
    });

    loadTransactions();
});
</script>

<?php
include __DIR__ . '/includes/footer.php';
?>

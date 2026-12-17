<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Wallets';
$currentPage = 'wallets';

include __DIR__ . '/includes/header.php';
?>

<h2 style="text-align: left; padding-left: 35px;">Wallets</h2>

<form id="wallet-form" class="auth-form page-form">
    <h3 id="wallet-form-title" style="margin-top: 0;">Tambah Wallet</h3>
    <p id="wallet-error" class="form-error" role="alert"></p>
    <p id="wallet-info" class="form-info" hidden></p>

    <input type="hidden" id="wallet-id" name="id" value="">

    <div class="form-row">
        <label for="wallet-name">Nama Wallet</label>
        <input id="wallet-name" name="wallet" type="text" placeholder="Contoh: GoPay, Tunai, BRI" required>
    </div>

    <div class="form-row">
        <label for="wallet-balance">Saldo (Rp)</label>
        <input id="wallet-balance" name="balance" type="number" min="0" step="any" required>
    </div>

    <div style="display: flex; gap: 10px;">
        <button type="submit" id="wallet-submit-btn">Tambah Wallet</button>
        <button type="button" id="wallet-cancel-btn" hidden style="padding: 10px 16px; border-radius: 8px; border: 1px solid var(--border-color); background: transparent; color: var(--text-primary); cursor: pointer;">
            Batal Edit
        </button>
    </div>
</form>

<h3 style="text-align: left; padding-left: 35px;">Daftar Wallet</h3>
<ul id="wallet-list" class="wallet-list"></ul>

<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!requireLogin()) return;

    const form = document.getElementById('wallet-form');
    const formTitle = document.getElementById('wallet-form-title');
    const idInput = document.getElementById('wallet-id');
    const nameInput = document.getElementById('wallet-name');
    const balanceInput = document.getElementById('wallet-balance');
    const submitBtn = document.getElementById('wallet-submit-btn');
    const cancelBtn = document.getElementById('wallet-cancel-btn');
    const errorBox = document.getElementById('wallet-error');
    const infoBox = document.getElementById('wallet-info');
    const list = document.getElementById('wallet-list');

    function resetForm() {
        idInput.value = '';
        form.reset();
        formTitle.textContent = 'Tambah Wallet';
        submitBtn.textContent = 'Tambah Wallet';
        cancelBtn.hidden = true;
    }

    function showInfo(msg) {
        infoBox.textContent = msg;
        infoBox.hidden = !msg;
    }

    async function loadWallets() {
        errorBox.textContent = '';
        list.innerHTML = '';

        try {
            const data = await api('/wallets.php', { auth: true });
            const wallets = data.wallets || [];

            if (wallets.length === 0) {
                list.innerHTML = '<li style="color: var(--text-muted);">Belum ada wallet.</li>';
                return;
            }

            await Promise.all(wallets.map(async (w) => {
                let walletBalance = w.balance ?? 0;
                if (w.balance === undefined) {
                    try {
                        const balData = await api(`/balance.php?wallet=${w.id}`, { auth: true });
                        walletBalance = balData.total_balance ?? 0;
                    } catch {
                        walletBalance = 0;
                    }
                }

                const li = document.createElement('li');
                li.className = 'wallet-item';

                const info = document.createElement('div');
                const walletName = w.wallet ?? w.name ?? '(Tanpa nama)';
                const balanceText = Number(walletBalance).toLocaleString('id-ID');
                info.innerHTML = `<strong>${walletName}</strong><br><small style="color: var(--text-muted);">Saldo: Rp ${balanceText}</small>`;

                const actions = document.createElement('div');
                actions.className = 'wallet-actions';

                const editBtn = document.createElement('button');
                editBtn.type = 'button';
                editBtn.className = 'btn-edit';
                editBtn.textContent = 'Edit';
                editBtn.addEventListener('click', () => {
                    idInput.value = w.id;
                    nameInput.value = walletName;
                    balanceInput.value = walletBalance;
                    formTitle.textContent = 'Edit Wallet';
                    submitBtn.textContent = 'Update Wallet';
                    cancelBtn.hidden = false;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });

                const deleteBtn = document.createElement('button');
                deleteBtn.type = 'button';
                deleteBtn.className = 'btn-delete';
                deleteBtn.textContent = 'Hapus';
                deleteBtn.addEventListener('click', async () => {
                    if (!confirm('Yakin hapus wallet ini?')) return;
                    errorBox.textContent = '';
                    showInfo('');
                    try {
                        await api('/wallets.php', {
                            method: 'DELETE',
                            body: { id: Number(w.id) },
                            auth: true,
                        });
                        showInfo('Wallet berhasil dihapus.');
                        await loadWallets();
                    } catch (err) {
                        errorBox.textContent = err.message || 'Gagal menghapus wallet.';
                    }
                });

                actions.append(editBtn, deleteBtn);
                li.append(info, actions);
                list.appendChild(li);
            }));
        } catch (err) {
            errorBox.textContent = err.message || 'Endpoint api/wallets.php belum tersedia.';
        }
    }

    cancelBtn.addEventListener('click', resetForm);

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorBox.textContent = '';
        showInfo('');
        submitBtn.disabled = true;

        const payload = {
            wallet: nameInput.value.trim(),
            balance: Number(balanceInput.value),
        };

        try {
            if (idInput.value) {
                payload.id = Number(idInput.value);
                await api('/wallets.php', { method: 'PUT', body: payload, auth: true });
                showInfo('Wallet berhasil diperbarui.');
            } else {
                await api('/wallets.php', { method: 'POST', body: payload, auth: true });
                showInfo('Wallet berhasil ditambahkan.');
            }
            resetForm();
            await loadWallets();
        } catch (err) {
            errorBox.textContent = err.message || 'Gagal menyimpan wallet.';
        } finally {
            submitBtn.disabled = false;
        }
    });

    loadWallets();
});
</script>

<?php
include __DIR__ . '/includes/footer.php';
?>
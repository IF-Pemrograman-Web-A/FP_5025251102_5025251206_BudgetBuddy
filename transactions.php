<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Transactions';
$currentPage = 'transactions';

include __DIR__ . '/includes/header.php';
?>

<h2>Transactions</h2>

<form id="transaction-form" class="auth-form" style="max-width: 100%; margin: 16px 0;">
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

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorBox.textContent = '';
        showInfo('');
        submitBtn.disabled = true;

        const payload = {
            amount: Number(amountInput.value),
            transactions_date: dateInput.value,
            category_id: Number(categoryInput.value),
            wallet_id: Number(walletInput.value),
            note: noteInput.value.trim(),
        };

        try {
            if (idInput.value) {
                payload.id = Number(idInput.value);
                await api('/transactions.php', { method: 'PUT', body: payload, auth: true });
                showInfo('Transaksi berhasil diperbarui.');
            } else {
                await api('/transactions.php', { method: 'POST', body: payload, auth: true });
                showInfo('Transaksi berhasil ditambahkan.');
            }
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

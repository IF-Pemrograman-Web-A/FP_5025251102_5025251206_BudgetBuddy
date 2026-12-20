<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Categories';
$currentPage = 'categories';

include __DIR__ . '/includes/header.php';
?>

<style>
    .category-page {
        max-width: 720px;
        margin: 1.5rem auto;
        padding: 0 1rem;
    }

    .category-card {
        background: var(--bg-surface);
        color: var(--text-primary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 1.25rem;
        margin-bottom: 1.25rem;
        box-shadow: var(--shadow-sm);
    }

    .category-card h2 {
        margin: 0 0 1rem;
        font-size: 1.2rem;
    }

    .category-form .form-group {
        margin-bottom: 0.9rem;
    }

    .category-form label {
        display: block;
        margin-bottom: 0.35rem;
        font-weight: 600;
        font-size: 0.9rem;
        color: var(--text-primary);
    }

    .category-form input,
    .category-form select {
        width: 100%;
        padding: 0.6rem 0.75rem;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        background: var(--input-bg);
        color: var(--text-primary);
        font-size: 0.95rem;
        box-sizing: border-box;
    }

    .category-form input::placeholder {
        color: var(--text-muted);
    }

    [data-theme="dark"] .category-form select {
        color-scheme: dark;
    }

    .category-form-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .category-alert {
        margin-bottom: 0.9rem;
        font-size: 0.9rem;
        border-radius: 8px;
    }

    .category-alert:not(:empty) {
        padding: 0.65rem 0.85rem;
    }

    .category-error {
        background: var(--error-bg);
        color: var(--error-text);
    }

    .category-info {
        background: var(--info-bg);
        color: var(--info-text);
    }

    .category-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .category-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--border-color);
    }

    .category-item:last-child {
        border-bottom: none;
    }

    .category-meta {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .type-badge {
        display: inline-block;
        padding: 0.15rem 0.55rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: capitalize;
    }

    .type-badge.income {
        background: rgba(34, 197, 94, 0.15);
        color: #15803d;
    }

    .type-badge.expense {
        background: rgba(239, 68, 68, 0.15);
        color: #b91c1c;
    }

    [data-theme="dark"] .type-badge.income {
        background: rgba(34, 197, 94, 0.2);
        color: #86efac;
    }

    [data-theme="dark"] .type-badge.expense {
        background: rgba(239, 68, 68, 0.2);
        color: #fca5a5;
    }

    .category-actions {
        display: flex;
        gap: 0.4rem;
    }

    .btn-primary,
    .btn-secondary,
    .btn-edit,
    .btn-delete {
        padding: 0.45rem 0.85rem;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .btn-primary {
        background: var(--accent);
        color: #ffffff;
    }

    .btn-primary:hover {
        background: var(--accent-hover);
    }

    .btn-secondary {
        background: #64748b;
        color: #ffffff;
    }

    .btn-edit {
        background: #2563eb;
        color: #ffffff;
    }

    .btn-delete {
        background: #dc2626;
        color: #ffffff;
    }
</style>


<main class="category-page">
    <section class="category-card">
        <h2 id="category-form-title">Tambah Kategori</h2>

        <p id="category-error" class="category-alert category-error"></p>
        <p id="category-info" class="category-alert category-info"></p>

        <form id="category-form" class="category-form">
            <input type="hidden" id="category-id" value="">

            <div class="form-group">
                <label for="category-name">Nama Kategori</label>
                <input type="text" id="category-name" placeholder="Contoh: Gaji, Makan, Transport" maxlength="100" required>
            </div>

            <div class="form-group">
                <label for="category-type">Tipe Kategori</label>
                <select id="category-type" required>
                    <option value="expense">Pengeluaran (expense)</option>
                    <option value="income">Pemasukan (income)</option>
                </select>
            </div>

            <div class="category-form-actions">
                <button type="submit" id="category-submit" class="btn-primary">Simpan Kategori</button>
                <button type="button" id="category-cancel" class="btn-secondary" hidden>Batal</button>
            </div>
        </form>
    </section>

    <section class="category-card">
        <h2>Daftar Kategori</h2>
        <ul id="category-list" class="category-list">
            <li style="color: var(--text-muted, #64748b);">Memuat...</li>
        </ul>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!requireLogin()) return;

    const form = document.getElementById('category-form');
    const formTitle = document.getElementById('category-form-title');
    const idInput = document.getElementById('category-id');
    const nameInput = document.getElementById('category-name');
    const typeInput = document.getElementById('category-type');
    const submitBtn = document.getElementById('category-submit');
    const cancelBtn = document.getElementById('category-cancel');
    const errorBox = document.getElementById('category-error');
    const infoBox = document.getElementById('category-info');
    const list = document.getElementById('category-list');

    function showInfo(msg) {
        infoBox.textContent = msg;
    }

    function resetForm() {
        idInput.value = '';
        nameInput.value = '';
        typeInput.value = 'expense';
        formTitle.textContent = 'Tambah Kategori';
        submitBtn.textContent = 'Simpan Kategori';
        cancelBtn.hidden = true;
    }

    cancelBtn.addEventListener('click', () => {
        errorBox.textContent = '';
        showInfo('');
        resetForm();
    });

    async function loadCategories() {
        errorBox.textContent = '';

        try {
            const data = await api('/categories.php', { auth: true });
            const categories = data.categories || [];

            list.innerHTML = '';
            if (categories.length === 0) {
                const empty = document.createElement('li');
                empty.style.color = 'var(--text-muted, #64748b)';
                empty.textContent = 'Belum ada kategori.';
                list.appendChild(empty);
                return;
            }

            categories.forEach((c) => {
                const li = document.createElement('li');
                li.className = 'category-item';

                const meta = document.createElement('div');
                meta.className = 'category-meta';

                const name = document.createElement('strong');
                name.textContent = c.category;

                const badge = document.createElement('span');
                const safeType = c.type === 'income' ? 'income' : 'expense';
                badge.className = `type-badge ${safeType}`;
                badge.textContent = c.type;

                meta.append(name, badge);

                const actions = document.createElement('div');
                actions.className = 'category-actions';

                const editBtn = document.createElement('button');
                editBtn.type = 'button';
                editBtn.className = 'btn-edit';
                editBtn.textContent = 'Edit';
                editBtn.addEventListener('click', () => {
                    errorBox.textContent = '';
                    showInfo('');
                    idInput.value = c.id;
                    nameInput.value = c.category;
                    typeInput.value = safeType;
                    formTitle.textContent = 'Edit Kategori';
                    submitBtn.textContent = 'Update Kategori';
                    cancelBtn.hidden = false;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });

                const deleteBtn = document.createElement('button');
                deleteBtn.type = 'button';
                deleteBtn.className = 'btn-delete';
                deleteBtn.textContent = 'Hapus';
                deleteBtn.addEventListener('click', async () => {
                    if (!confirm(`Yakin hapus kategori "${c.category}"?`)) return;
                    errorBox.textContent = '';
                    showInfo('');
                    try {
                        await api('/categories.php', {
                            method: 'DELETE',
                            body: { id: Number(c.id) },
                            auth: true,
                        });
                        if (idInput.value === String(c.id)) resetForm();
                        showInfo('Kategori berhasil dihapus.');
                        await loadCategories();
                    } catch (err) {
                        errorBox.textContent = err.message || 'Gagal menghapus kategori.';
                    }
                });

                actions.append(editBtn, deleteBtn);
                li.append(meta, actions);
                list.appendChild(li);
            });
        } catch (err) {
            list.innerHTML = '';
            errorBox.textContent = err.message || 'Gagal memuat kategori.';
        }
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorBox.textContent = '';
        showInfo('');

        const category = nameInput.value.trim();
        const type = typeInput.value;
        const editId = idInput.value;

        if (!category) {
            errorBox.textContent = 'Nama kategori wajib diisi.';
            return;
        }

        submitBtn.disabled = true;
        try {
            if (editId) {
                await api('/categories.php', {
                    method: 'PUT',
                    body: { id: Number(editId), category, type },
                    auth: true,
                });
                showInfo('Kategori berhasil diperbarui.');
            } else {
                await api('/categories.php', {
                    method: 'POST',
                    body: { category, type },
                    auth: true,
                });
                showInfo('Kategori berhasil dibuat.');
            }
            resetForm();
            await loadCategories();
        } catch (err) {
            errorBox.textContent = err.message || 'Gagal menyimpan kategori.';
        } finally {
            submitBtn.disabled = false;
        }
    });

    loadCategories();
});
</script>

<?php include __DIR__ . '/includes/footer.php';?>

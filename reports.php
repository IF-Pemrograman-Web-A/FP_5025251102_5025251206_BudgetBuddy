<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Reports';
$currentPage = 'reports';

include __DIR__ . '/includes/header.php';
?>

<section class="report-page">
    <div class="dash-header">
        <div>
            <h2>Reports</h2>
            <p class="dash-subtitle" id="rep-period-label">Ringkasan laporan keuangan</p>
        </div>
        <div class="dash-actions no-print">
            <button type="button" id="rep-export-btn" class="btn-outline-link">Export CSV</button>
            <button type="button" id="rep-print-btn" class="btn-primary-link">Cetak</button>
        </div>
    </div>

    <p id="rep-error" class="form-error" role="alert"></p>

    <form id="report-filter-form" class="auth-form report-filter no-print">
        <div class="filter-grid">
            <div class="form-row">
                <label for="rep-month">Pilih Bulan</label>
                <input id="rep-month" type="month">
            </div>
            <div class="form-row">
                <label for="rep-start">Tanggal Mulai</label>
                <input id="rep-start" type="date">
            </div>
            <div class="form-row">
                <label for="rep-end">Tanggal Akhir</label>
                <input id="rep-end" type="date">
            </div>
            <div class="form-row">
                <label for="rep-type">Tipe</label>
                <select id="rep-type">
                    <option value="">Semua tipe</option>
                    <option value="income">Pemasukan (income)</option>
                    <option value="expense">Pengeluaran (expense)</option>
                </select>
            </div>
            <div class="form-row">
                <label for="rep-category">Kategori</label>
                <select id="rep-category">
                    <option value="">Semua kategori</option>
                </select>
            </div>
            <div class="form-row">
                <label for="rep-wallet">Wallet</label>
                <select id="rep-wallet">
                    <option value="">Semua wallet</option>
                </select>
            </div>
        </div>
        <div class="filter-actions">
            <button type="submit" id="rep-apply-btn">Terapkan Filter</button>
            <button type="button" id="rep-reset-btn" class="btn-outline-link">Reset</button>
        </div>
    </form>

    <div class="summary-grid">
        <article class="summary-card">
            <span class="summary-label">Total Pemasukan</span>
            <strong class="summary-value text-income" id="rep-income">Rp 0</strong>
            <small class="summary-note">Sesuai filter aktif</small>
        </article>
        <article class="summary-card">
            <span class="summary-label">Total Pengeluaran</span>
            <strong class="summary-value text-expense" id="rep-expense">Rp 0</strong>
            <small class="summary-note">Sesuai filter aktif</small>
        </article>
        <article class="summary-card">
            <span class="summary-label">Arus Kas Bersih</span>
            <strong class="summary-value" id="rep-net">Rp 0</strong>
            <small class="summary-note" id="rep-count">0 transaksi</small>
        </article>
        <article class="summary-card">
            <span class="summary-label" id="rep-ref-label">Total Saldo</span>
            <strong class="summary-value" id="rep-ref-balance">Rp 0</strong>
            <small class="summary-note" id="rep-ref-note">Dari endpoint balance</small>
        </article>
    </div>

    <div class="dash-panels">
        <section class="panel-card">
            <h3>Ringkasan per Kategori</h3>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Tipe</th>
                            <th class="num">Jml</th>
                            <th class="num">Total</th>
                            <th class="num">Porsi</th>
                        </tr>
                    </thead>
                    <tbody id="rep-category-body">
                        <tr><td colspan="5" class="empty-text">Memuat...</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel-card">
            <h3>Ringkasan per Wallet</h3>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Wallet</th>
                            <th class="num">Masuk</th>
                            <th class="num">Keluar</th>
                            <th class="num">Arus Kas</th>
                            <th class="num">Saldo Wallet</th>
                        </tr>
                    </thead>
                    <tbody id="rep-wallet-body">
                        <tr><td colspan="5" class="empty-text">Memuat...</td></tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <section class="panel-card">
        <h3>Detail Transaksi</h3>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Catatan</th>
                        <th>Kategori</th>
                        <th>Wallet</th>
                        <th>Tipe</th>
                        <th class="num">Nominal</th>
                    </tr>
                </thead>
                <tbody id="rep-tx-body">
                    <tr><td colspan="6" class="empty-text">Memuat...</td></tr>
                </tbody>
            </table>
        </div>
    </section>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!requireLogin()) return;

    const filterForm = document.getElementById('report-filter-form');
    const monthInput = document.getElementById('rep-month');
    const startInput = document.getElementById('rep-start');
    const endInput = document.getElementById('rep-end');
    const typeSelect = document.getElementById('rep-type');
    const categorySelect = document.getElementById('rep-category');
    const walletSelect = document.getElementById('rep-wallet');
    const applyBtn = document.getElementById('rep-apply-btn');
    const resetBtn = document.getElementById('rep-reset-btn');
    const exportBtn = document.getElementById('rep-export-btn');
    const printBtn = document.getElementById('rep-print-btn');

    const errorEl = document.getElementById('rep-error');
    const periodLabelEl = document.getElementById('rep-period-label');
    const incomeEl = document.getElementById('rep-income');
    const expenseEl = document.getElementById('rep-expense');
    const netEl = document.getElementById('rep-net');
    const countEl = document.getElementById('rep-count');
    const refLabelEl = document.getElementById('rep-ref-label');
    const refBalanceEl = document.getElementById('rep-ref-balance');
    const refNoteEl = document.getElementById('rep-ref-note');
    const categoryBody = document.getElementById('rep-category-body');
    const walletBody = document.getElementById('rep-wallet-body');
    const txBody = document.getElementById('rep-tx-body');

    let categories = [];
    let wallets = [];
    let categoryMap = new Map();
    let walletMap = new Map();
    let lastFilteredRows = [];

    function formatRp(value) {
        const num = Number(value) || 0;
        const abs = Math.abs(num).toLocaleString('id-ID');
        return num < 0 ? `-Rp ${abs}` : `Rp ${abs}`;
    }

    function setAmountClass(el, value) {
        el.classList.remove('text-income', 'text-expense');
        if (value > 0) el.classList.add('text-income');
        if (value < 0) el.classList.add('text-expense');
    }

    function getMonthRange(year, month) {
        const m = String(month).padStart(2, '0');
        const lastDay = new Date(year, month, 0).getDate();
        return {
            start: `${year}-${m}-01`,
            end: `${year}-${m}-${String(lastDay).padStart(2, '0')}`,
        };
    }

    function getCurrentMonthValue() {
        const now = new Date();
        return `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}`;
    }

    function applyMonthToDates() {
        if (!monthInput.value) {
            startInput.value = '';
            endInput.value = '';
            return;
        }
        const [y, m] = monthInput.value.split('-').map(Number);
        const { start, end } = getMonthRange(y, m);
        startInput.value = start;
        endInput.value = end;
    }

    function syncMonthFromDates() {
        if (!startInput.value || !endInput.value) {
            monthInput.value = '';
            return;
        }
        const [sy, sm] = startInput.value.split('-').map(Number);
        const { start, end } = getMonthRange(sy, sm);
        monthInput.value = (startInput.value === start && endInput.value === end)
            ? `${sy}-${String(sm).padStart(2, '0')}`
            : '';
    }

    function normalizeTx(t) {
        const cat = t.category_id !== undefined ? categoryMap.get(Number(t.category_id)) : null;
        const wal = t.wallet_id !== undefined ? walletMap.get(Number(t.wallet_id)) : null;
        return {
            id: Number(t.id),
            date: t.transactions_date || '',
            note: t.note || '-',
            amount: Number(t.amount) || 0,
            type: t.type || (cat ? cat.type : ''),
            category: t.category || (cat ? cat.category : '-'),
            categoryId: t.category_id !== undefined ? Number(t.category_id) : null,
            wallet: t.wallet || (wal ? wal.wallet : '-'),
            walletId: t.wallet_id !== undefined ? Number(t.wallet_id) : null,
        };
    }

    function createCell(text, className) {
        const td = document.createElement('td');
        if (className) td.className = className;
        td.textContent = text;
        return td;
    }

    function createTypeBadge(type) {
        const span = document.createElement('span');
        if (type === 'income') {
            span.className = 'badge-type badge-income';
            span.textContent = 'Income';
        } else if (type === 'expense') {
            span.className = 'badge-type badge-expense';
            span.textContent = 'Expense';
        } else {
            span.textContent = '-';
        }
        return span;
    }

    async function loadMeta() {
        const [catData, walData] = await Promise.all([
            api('/categories.php', { auth: true }),
            api('/wallets.php', { auth: true }),
        ]);

        categories = catData.categories || [];
        const rawWallets = walData.wallets || [];
        wallets = await Promise.all(
            rawWallets.map(async (w) => {
                const balData = await api(`/balance.php?wallet=${encodeURIComponent(w.id)}`, { auth: true });
                return { ...w, balance: Number(balData.total_balance) || 0 };
            })
        );
        
        categoryMap = new Map(categories.map((c) => [Number(c.id), c]));
        walletMap = new Map(wallets.map((w) => [Number(w.id), w]));

        categorySelect.innerHTML = '<option value="">Semua kategori</option>';
        categories.forEach((c) => {
            const opt = document.createElement('option');
            opt.value = c.id;
            opt.textContent = `${c.category} (${c.type})`;
            categorySelect.appendChild(opt);
        });

        walletSelect.innerHTML = '<option value="">Semua wallet</option>';
        wallets.forEach((w) => {
            const opt = document.createElement('option');
            opt.value = w.id;
            opt.textContent = w.wallet;
            walletSelect.appendChild(opt);
        });
    }

    function renderTables(rows, totalIncome, totalExpense, selectedWallet) {
        categoryBody.innerHTML = '';
        if (rows.length === 0) {
            categoryBody.innerHTML = '<tr><td colspan="5" class="empty-text">Tidak ada data transaksi.</td></tr>';
        } else {
            const groups = new Map();
            rows.forEach((r) => {
                const key = `${r.category}__${r.type}`;
                if (!groups.has(key)) {
                    groups.set(key, { category: r.category, type: r.type, count: 0, total: 0 });
                }
                const g = groups.get(key);
                g.count += 1;
                g.total += r.amount;
            });

            const sortedGroups = Array.from(groups.values()).sort((a, b) => {
                if (a.type !== b.type) return a.type.localeCompare(b.type);
                return b.total - a.total;
            });

            sortedGroups.forEach((g) => {
                const tr = document.createElement('tr');
                const denom = g.type === 'income' ? totalIncome : totalExpense;
                const pct = denom > 0 ? `${((g.total / denom) * 100).toFixed(1)}%` : '0%';

                const typeTd = document.createElement('td');
                typeTd.appendChild(createTypeBadge(g.type));

                const totalClass = g.type === 'income' ? 'num text-income' : g.type === 'expense' ? 'num text-expense' : 'num';
                tr.append(
                    createCell(g.category),
                    typeTd,
                    createCell(String(g.count), 'num'),
                    createCell(formatRp(g.total), totalClass),
                    createCell(pct, 'num')
                );
                categoryBody.appendChild(tr);
            });
        }

        walletBody.innerHTML = '';
        const targetWallets = selectedWallet ? [selectedWallet] : wallets;
        if (targetWallets.length === 0) {
            walletBody.innerHTML = '<tr><td colspan="5" class="empty-text">Belum ada wallet.</td></tr>';
        } else {
            const walletStats = new Map();
            targetWallets.forEach((w) => {
                walletStats.set(w.wallet, { name: w.wallet, income: 0, expense: 0, balance: Number(w.balance) || 0 });
            });

            rows.forEach((r) => {
                if (!walletStats.has(r.wallet)) return;
                const stat = walletStats.get(r.wallet);
                if (r.type === 'income') stat.income += r.amount;
                else if (r.type === 'expense') stat.expense += r.amount;
            });

            walletStats.forEach((s) => {
                const net = s.income - s.expense;
                const netClass = net > 0 ? 'num text-income' : net < 0 ? 'num text-expense' : 'num';
                const tr = document.createElement('tr');
                tr.append(
                    createCell(s.name),
                    createCell(formatRp(s.income), 'num text-income'),
                    createCell(formatRp(s.expense), 'num text-expense'),
                    createCell(formatRp(net), netClass),
                    createCell(formatRp(s.balance), 'num')
                );
                walletBody.appendChild(tr);
            });
        }

        txBody.innerHTML = '';
        if (rows.length === 0) {
            txBody.innerHTML = '<tr><td colspan="6" class="empty-text">Tidak ada transaksi sesuai filter.</td></tr>';
        } else {
            rows.forEach((r) => {
                const tr = document.createElement('tr');
                const typeTd = document.createElement('td');
                typeTd.appendChild(createTypeBadge(r.type));

                const prefix = r.type === 'income' ? '+' : r.type === 'expense' ? '-' : '';
                const amountClass = r.type === 'income' ? 'num text-income' : r.type === 'expense' ? 'num text-expense' : 'num';

                tr.append(
                    createCell(r.date || '-'),
                    createCell(r.note),
                    createCell(r.category),
                    createCell(r.wallet),
                    typeTd,
                    createCell(`${prefix}${formatRp(r.amount)}`, amountClass)
                );
                txBody.appendChild(tr);
            });
        }
    }

    async function loadReport() {
        errorEl.textContent = '';

        const startDate = startInput.value;
        const endDate = endInput.value;
        const type = typeSelect.value;
        const categoryId = categorySelect.value;
        const walletId = walletSelect.value;

        if ((startDate && !endDate) || (!startDate && endDate)) {
            errorEl.textContent = 'Isi tanggal mulai dan tanggal akhir sekaligus.';
            return;
        }
        if (startDate && endDate && startDate > endDate) {
            errorEl.textContent = 'Tanggal mulai tidak boleh melebihi tanggal akhir.';
            return;
        }

        const hasRange = Boolean(startDate && endDate);
        const selectedCategory = categoryId ? categoryMap.get(Number(categoryId)) : null;
        const selectedWallet = walletId ? walletMap.get(Number(walletId)) : null;

        let txPath = '/transactions.php';
        if (hasRange) {
            txPath = `/transactions.php?start_date=${encodeURIComponent(startDate)}&end_date=${encodeURIComponent(endDate)}`;
        } else if (type) {
            txPath = `/transactions.php?type=${encodeURIComponent(type)}`;
        } else if (categoryId) {
            txPath = `/transactions.php?category=${encodeURIComponent(categoryId)}`;
        } else if (walletId) {
            txPath = `/transactions.php?wallet=${encodeURIComponent(walletId)}`;
        }

        let balancePath = '/balance.php';
        let refLabel = 'Total Saldo Keseluruhan';
        let refNote = 'Akumulasi semua transaksi';

        if (walletId && selectedWallet) {
            balancePath = `/balance.php?wallet=${encodeURIComponent(walletId)}`;
            refLabel = `Saldo Arus Kas (${selectedWallet.wallet})`;
            refNote = 'Akumulasi transaksi di wallet ini';
        } else if (monthInput.value) {
            const [y, m] = monthInput.value.split('-').map(Number);
            const monthName = new Date(y, m - 1, 1).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
            balancePath = `/balance.php?year=${y}&month=${m}`;
            refLabel = `Saldo Bulan ${monthName}`;
            refNote = 'Total bersih bulan terpilih';
        }

        applyBtn.disabled = true;
        try {
            const [txData, balData] = await Promise.all([
                api(txPath, { auth: true }),
                api(balancePath, { auth: true }),
            ]);

            const normalized = (txData.transactions || []).map(normalizeTx);
            const filtered = normalized.filter((r) => {
                if (hasRange && (r.date < startDate || r.date > endDate)) return false;
                if (type && r.type !== type) return false;
                if (selectedCategory) {
                    const matchId = r.categoryId !== null && r.categoryId === Number(selectedCategory.id);
                    const matchName = r.categoryId === null && r.category === selectedCategory.category && r.type === selectedCategory.type;
                    if (!matchId && !matchName) return false;
                }
                if (selectedWallet) {
                    const matchId = r.walletId !== null && r.walletId === Number(selectedWallet.id);
                    const matchName = r.walletId === null && r.wallet === selectedWallet.wallet;
                    if (!matchId && !matchName) return false;
                }
                return true;
            });

            filtered.sort((a, b) => {
                if (a.date !== b.date) return b.date.localeCompare(a.date);
                return b.id - a.id;
            });

            lastFilteredRows = filtered;

            let totalIncome = 0;
            let totalExpense = 0;
            filtered.forEach((r) => {
                if (r.type === 'income') totalIncome += r.amount;
                else if (r.type === 'expense') totalExpense += r.amount;
            });
            const net = totalIncome - totalExpense;
            const refBalance = Number(balData.total_balance) || 0;

            incomeEl.textContent = formatRp(totalIncome);
            expenseEl.textContent = formatRp(totalExpense);
            netEl.textContent = formatRp(net);
            setAmountClass(netEl, net);
            countEl.textContent = `${filtered.length} transaksi`;

            refLabelEl.textContent = refLabel;
            refBalanceEl.textContent = formatRp(refBalance);
            refNoteEl.textContent = refNote;
            setAmountClass(refBalanceEl, refBalance);

            periodLabelEl.textContent = hasRange
                ? `Periode ${startDate} s/d ${endDate}`
                : 'Semua periode transaksi';

            renderTables(filtered, totalIncome, totalExpense, selectedWallet);
        } catch (err) {
            errorEl.textContent = err.message || 'Gagal memuat laporan.';
        } finally {
            applyBtn.disabled = false;
        }
    }

    function exportCsv() {
        if (lastFilteredRows.length === 0) {
            errorEl.textContent = 'Tidak ada data untuk diekspor.';
            return;
        }
        const esc = (v) => `"${String(v ?? '').replaceAll('"', '""')}"`;
        const lines = [
            ['Tanggal', 'Catatan', 'Kategori', 'Wallet', 'Tipe', 'Nominal'].map(esc).join(','),
            ...lastFilteredRows.map((r) => [
                r.date, r.note, r.category, r.wallet, r.type, r.amount,
            ].map(esc).join(',')),
        ];
        const blob = new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        const suffix = (startInput.value && endInput.value) ? `${startInput.value}_${endInput.value}` : 'semua';
        a.download = `laporan-budgetbuddy-${suffix}.csv`;
        document.body.appendChild(a);
        a.click();
        a.remove();
        URL.revokeObjectURL(url);
    }

    monthInput.addEventListener('change', applyMonthToDates);
    startInput.addEventListener('change', syncMonthFromDates);
    endInput.addEventListener('change', syncMonthFromDates);

    filterForm.addEventListener('submit', (e) => {
        e.preventDefault();
        loadReport();
    });

    resetBtn.addEventListener('click', () => {
        monthInput.value = '';
        startInput.value = '';
        endInput.value = '';
        typeSelect.value = '';
        categorySelect.value = '';
        walletSelect.value = '';
        loadReport();
    });

    exportBtn.addEventListener('click', exportCsv);
    printBtn.addEventListener('click', () => window.print());

    (async () => {
        try {
            monthInput.value = getCurrentMonthValue();
            applyMonthToDates();
            await loadMeta();
            await loadReport();
        } catch (err) {
            errorEl.textContent = err.message || 'Gagal menyiapkan halaman laporan.';
        }
    })();
});
</script>

<?php
include __DIR__ . '/includes/footer.php';
?>

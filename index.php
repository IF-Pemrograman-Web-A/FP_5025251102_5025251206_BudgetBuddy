<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Home';
$currentPage = 'home';

include __DIR__ . '/includes/header.php';
?>

<!-- START OF LANDING PAGE HTML -->

<section class="landing-section" id="fitur" data-auth="guest">
    <p class="eyebrow">Lebih sadar, lebih teratur</p>
    <h2>Semua keuanganmu, lebih mudah dipahami</h2>
    <p class="section-intro">
        Catat kebiasaan finansialmu dan lihat ke mana uangmu pergi.
        Mulai dari hal kecil, satu transaksi setiap kali.
    </p>

    <section class="feature-list">
        <article class="feature-card">
            <h3>Catat pemasukan dan pengeluaran</h3>
            <p>Simpan transaksi harian agar catatan keuanganmu tidak tercecer.</p>
        </article>

        <article class="feature-card">
            <h3>Pantau saldo tiap dompet</h3>
            <p>Lihat ringkasan saldo dari dompet yang kamu gunakan.</p>
        </article>

        <article class="feature-card">
            <h3>Lihat ringkasan keuangan</h3>
            <p>Periksa kembali pemasukan dan pengeluaranmu dalam satu tampilan.</p>
        </article>

        <article class="feature-card">
            <h3>Kenali kebiasaan belanja</h3>
            <p>Gunakan riwayat transaksi untuk mengetahui pola pengeluaranmu.</p>
        </article>
    </section>
</section>

<section class="landing-section how-it-works" id="cara-kerja" data-auth="guest">
    <p class="eyebrow">Mulai dalam tiga langkah</p>
    <h2>Cara kerjanya sederhana</h2>

    <section class="steps-list">
        <article class="step-card">
            <span class="step-number">01</span>
            <h3>Buat akun</h3>
            <p>Daftar untuk mulai menyimpan catatan keuanganmu.</p>
        </article>

        <article class="step-card">
            <span class="step-number">02</span>
            <h3>Catat transaksi</h3>
            <p>Masukkan pemasukan atau pengeluaran dan pilih dompetnya.</p>
        </article>

        <article class="step-card">
            <span class="step-number">03</span>
            <h3>Pantau ringkasan</h3>
            <p>Lihat saldo dan riwayat transaksi, lalu gunakan informasinya untuk merencanakan langkah berikutnya.</p>
        </article>
    </section>
</section>

<section class="landing-section faq" id="faq" data-auth="guest">
    <p class="eyebrow">Pertanyaan umum</p>
    <h2>Yang mungkin ingin kamu tahu</h2>

    <details>
        <summary>Apakah BudgetBuddy gratis?</summary>
        <p>Untuk sementara iya, kalau udah agak besar nanti bayar.</p>
    </details>

    <details>
        <summary>Apakah saya perlu menghubungkan rekening bank?</summary>
        <p>Sementara tidak, integrasi API ribet, tapi kalau udah agak besar mungkin bisa.</p>
    </details>

    <details>
        <summary>Apakah catatan keuangan saya aman?</summary>
        <p>Jelas aman sekali, tiap user hanya bisa melihat catatan mereka sendiri</p>
    </details>

    <details>
        <summary>Bisakah saya memakai BudgetBuddy lewat ponsel?</summary>
        <p>Platform ini memang dirancang untuk berbagai platform, jadi device apapun bisa</p>
    </details>
</section>

<section class="landing-section developer" id="developer" data-auth="guest">
    <p class="eyebrow">Di balik BudgetBuddy</p>
    <h2>Dibuat untuk membantu mengelola uang dengan lebih sadar</h2>

    <article class="developer-card">
        <h3>rexaeca</h3>
        <p class="developer-role">Dedicated front-end developer</p>
        <p>
            “Saya membuat BudgetBuddy karena ingin pencatatan keuangan terasa
            lebih sederhana dan mudah dilakukan setiap hari.”
        </p>
        <a href="https://github.com/rexaeca">Kenali developer</a>
    </article>

    <article class="developer-card">
        <h3>mindofkaka</h3>
        <p class="developer-role">Dedicated back-end developer</p>
        <p>
            “Sama kaya rexaeca”
        </p>
        <a href="https://github.com/mindofkaka">Kenali developer</a>
    </article>
</section>

<section class="landing-cta" data-auth="guest">
    <h2>Mulai rapikan catatan keuanganmu</h2>
    <p>Buat akun dan mulai dengan mencatat transaksi pertamamu.</p>
    <a class="cta-button" href="sign-up.php">Daftar akun</a>
</section>

<!-- END OF LANDING PAGE HTML -->

<section class="dashboard" data-auth="user">
    <div class="dash-header">
        <div>
            <h2 id="dash-greeting">Dashboard</h2>
            <p class="dash-subtitle" id="dash-period">Ringkasan keuangan Anda</p>
        </div>
        <div class="dash-actions">
            <a href="transactions.php" class="btn-primary-link">+ Transaksi</a>
            <a href="wallets.php" class="btn-outline-link">Wallet</a>
            <a href="reports.php" class="btn-outline-link">Reports</a>
        </div>
    </div>

    <p id="dash-error" class="form-error" role="alert"></p>

    <div class="summary-grid">
        <article class="summary-card">
            <span class="summary-label">Total Saldo (Arus Kas)</span>
            <strong class="summary-value" id="dash-total-balance">Memuat...</strong>
            <small class="summary-note">Akumulasi seluruh transaksi</small>
        </article>
        <article class="summary-card">
            <span class="summary-label">Saldo Bulan Ini</span>
            <strong class="summary-value" id="dash-month-balance">Memuat...</strong>
            <small class="summary-note" id="dash-month-label">-</small>
        </article>
        <article class="summary-card">
            <span class="summary-label">Pemasukan Bulan Ini</span>
            <strong class="summary-value text-income" id="dash-month-income">Memuat...</strong>
            <small class="summary-note">Total kategori income</small>
        </article>
        <article class="summary-card">
            <span class="summary-label">Pengeluaran Bulan Ini</span>
            <strong class="summary-value text-expense" id="dash-month-expense">Memuat...</strong>
            <small class="summary-note">Total kategori expense</small>
        </article>
    </div>

    <section class="charts-grid">
    <div class="chart-card">
        <h3>Arus Kas 6 Bulan Terakhir</h3>
        <div class="chart-wrapper">
            <canvas id="cashflowChart"></canvas>
        </div>
    </div>

    <div class="chart-card">
        <h3>Pengeluaran per Kategori (Bulan Ini)</h3>
        <div class="chart-wrapper">
            <canvas id="categoryChart"></canvas>
            <p id="categoryChartEmpty" class="chart-empty" hidden>Belum ada pengeluaran bulan ini.</p>
        </div>
    </div>
</section>

    <div class="dash-panels">
        <section class="panel-card">
            <div class="panel-head">
                <h3>Daftar Wallet</h3>
                <a href="wallets.php">Kelola</a>
            </div>
            <p class="summary-note" id="dash-wallet-total" style="margin: 0 0 12px;"></p>
            <ul id="dash-wallet-list" class="mini-list">
                <li class="empty-text">Memuat...</li>
            </ul>
        </section>

        <section class="panel-card">
            <div class="panel-head">
                <h3>5 Transaksi Terbaru</h3>
                <a href="transactions.php">Lihat semua</a>
            </div>
            <ul id="dash-recent-list" class="mini-list">
                <li class="empty-text">Memuat...</li>
            </ul>
        </section>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!Auth.getToken()) return;

    const greetingEl = document.getElementById('dash-greeting');
    const periodEl = document.getElementById('dash-period');
    const errorEl = document.getElementById('dash-error');
    const totalBalanceEl = document.getElementById('dash-total-balance');
    const monthBalanceEl = document.getElementById('dash-month-balance');
    const monthLabelEl = document.getElementById('dash-month-label');
    const monthIncomeEl = document.getElementById('dash-month-income');
    const monthExpenseEl = document.getElementById('dash-month-expense');
    const walletTotalEl = document.getElementById('dash-wallet-total');
    const walletListEl = document.getElementById('dash-wallet-list');
    const recentListEl = document.getElementById('dash-recent-list');

    let cashflowChartInstance = null;
let categoryChartInstance = null;

function formatRpShort(value) {
    const num = Number(value) || 0;
    const abs = Math.abs(num);
    if (abs >= 1_000_000) return `${num < 0 ? '-' : ''}Rp ${(abs / 1_000_000).toLocaleString('id-ID', { maximumFractionDigits: 1 })} jt`;
    if (abs >= 1_000) return `${num < 0 ? '-' : ''}Rp ${(abs / 1_000).toLocaleString('id-ID', { maximumFractionDigits: 0 })} rb`;
    return `${num < 0 ? '-' : ''}Rp ${abs.toLocaleString('id-ID')}`;
}

function formatRpChart(value) {
    const num = Number(value) || 0;
    const abs = Math.abs(num).toLocaleString('id-ID');
    return num < 0 ? `-Rp ${abs}` : `Rp ${abs}`;
}

async function loadCharts() {
    const cashflowCanvas = document.getElementById('cashflowChart');
    const categoryCanvas = document.getElementById('categoryChart');
    const categoryEmptyEl = document.getElementById('categoryChartEmpty');
    if (!cashflowCanvas || !categoryCanvas) return;

    // Siapkan rentang 6 bulan terakhir (aman saat pergantian tahun / akhir bulan)
    const now = new Date();
    const months = [];
    for (let i = 5; i >= 0; i--) {
        const d = new Date(now.getFullYear(), now.getMonth() - i, 1);
        const key = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`;
        const label = d.toLocaleDateString('id-ID', { month: 'short', year: '2-digit' });
        months.push({ key, label, income: 0, expense: 0 });
    }
    const monthMap = new Map(months.map((m) => [m.key, m]));
    const startDate = `${months[0].key}-01`;
    const currentMonthKey = months[months.length - 1].key;

    const [txData, catData] = await Promise.all([
        api(`/transactions.php?start_date=${startDate}`, { auth: true }),
        api('/categories.php', { auth: true }),
    ]);

    const txList = Array.isArray(txData) ? txData : (txData.transactions || []);
    const categories = catData.categories || [];
    const categoryMap = new Map(categories.map((c) => [Number(c.id), c]));

    const expenseByCategory = new Map();

    txList.forEach((t) => {
        const rawDate = t.transactions_date || t.date || t.created_at || '';
        const monthKey = String(rawDate).slice(0, 7);
        const amount = Number(t.amount) || 0;

        const cat = categoryMap.get(Number(t.category_id));
        const type = t.type || (cat ? cat.type : '');
        const catName = t.category || (cat ? cat.category : 'Lainnya');

        const bucket = monthMap.get(monthKey);
        if (bucket) {
            if (type === 'income') bucket.income += amount;
            else if (type === 'expense') bucket.expense += amount;
        }

        if (monthKey === currentMonthKey && type === 'expense' && amount > 0) {
            expenseByCategory.set(catName, (expenseByCategory.get(catName) || 0) + amount);
        }
    });

    // 1. Bar Chart: Arus Kas 6 Bulan Terakhir
    if (cashflowChartInstance) cashflowChartInstance.destroy();
    cashflowChartInstance = new Chart(cashflowCanvas, {
        type: 'bar',
        data: {
            labels: months.map((m) => m.label),
            datasets: [
                {
                    label: 'Pemasukan',
                    data: months.map((m) => m.income),
                    backgroundColor: '#22a04b',
                    borderRadius: 6,
                },
                {
                    label: 'Pengeluaran',
                    data: months.map((m) => m.expense),
                    backgroundColor: '#dc3545',
                    borderRadius: 6,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    callbacks: {
                        label: (ctx) => `${ctx.dataset.label}: ${formatRpChart(ctx.parsed.y)}`,
                    },
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: (val) => formatRpShort(val) },
                },
            },
        },
    });

    // 2. Doughnut Chart: Pengeluaran per Kategori Bulan Ini
    if (categoryChartInstance) categoryChartInstance.destroy();

    if (expenseByCategory.size === 0) {
        categoryCanvas.style.display = 'none';
        if (categoryEmptyEl) categoryEmptyEl.hidden = false;
        return;
    }

    categoryCanvas.style.display = 'block';
    if (categoryEmptyEl) categoryEmptyEl.hidden = true;

    const palette = [
        '#ef4444', '#f59e0b', '#3b82f6', '#8b5cf6',
        '#14b8a6', '#ec4899', '#64748b', '#22c55e',
    ];

    categoryChartInstance = new Chart(categoryCanvas, {
        type: 'doughnut',
        data: {
            labels: Array.from(expenseByCategory.keys()),
            datasets: [
                {
                    data: Array.from(expenseByCategory.values()),
                    backgroundColor: palette,
                    borderWidth: 1,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    callbacks: {
                        label: (ctx) => `${ctx.label}: ${formatRpChart(ctx.parsed)}`,
                    },
                },
            },
        },
    });
}

    function formatRp(value) {
        const num = Number(value) || 0;
        const abs = Math.abs(num).toLocaleString('id-ID');
        return num < 0 ? `-Rp ${abs}` : `Rp ${abs}`;
    }

    function getMonthRange(year, month) {
        const m = String(month).padStart(2, '0');
        const lastDay = new Date(year, month, 0).getDate();
        return {
            start: `${year}-${m}-01`,
            end: `${year}-${m}-${String(lastDay).padStart(2, '0')}`,
        };
    }

    function setAmountClass(el, value) {
        el.classList.remove('text-income', 'text-expense');
        if (value > 0) el.classList.add('text-income');
        if (value < 0) el.classList.add('text-expense');
    }

    async function loadDashboard() {
        errorEl.textContent = '';

        await loadCharts();
        const now = new Date();
        const year = now.getFullYear();
        const month = now.getMonth() + 1;
        const monthName = now.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
        const { start, end } = getMonthRange(year, month);

        periodEl.textContent = `Ringkasan periode ${monthName}`;
        monthLabelEl.textContent = monthName;

        try {
            const [
                user,
                totalBalData,
                monthBalData,
                monthTxData,
                recentTxData,
                walletsData,
                categoriesData,
            ] = await Promise.all([
                getCurrentUser().catch(() => null),
                api('/balance.php', { auth: true }),
                api(`/balance.php?year=${year}&month=${month}`, { auth: true }),
                api(`/transactions.php?start_date=${start}&end_date=${end}`, { auth: true }),
                api('/transactions.php?latest=5', { auth: true }),
                api('/wallets.php', { auth: true }),
                api('/categories.php', { auth: true }),
            ]);

            if (user && user.username) {
                greetingEl.textContent = `Halo, ${user.username}`;
            }

            const totalBalance = Number(totalBalData.total_balance) || 0;
            const monthBalance = Number(monthBalData.total_balance) || 0;
            totalBalanceEl.textContent = formatRp(totalBalance);
            monthBalanceEl.textContent = formatRp(monthBalance);
            setAmountClass(totalBalanceEl, totalBalance);
            setAmountClass(monthBalanceEl, monthBalance);

            const monthTxs = monthTxData.transactions || [];
            let monthIncome = 0;
            let monthExpense = 0;
            monthTxs.forEach((t) => {
                const amount = Number(t.amount) || 0;
                if (t.type === 'income') monthIncome += amount;
                else if (t.type === 'expense') monthExpense += amount;
            });
            monthIncomeEl.textContent = formatRp(monthIncome);
            monthExpenseEl.textContent = formatRp(monthExpense);

            const categories = categoriesData.categories || [];
            const categoryMap = new Map(categories.map((c) => [Number(c.id), c]));

            const wallets = walletsData.wallets || [];
            const walletMap = new Map(wallets.map((w) => [Number(w.id), w]));

                        walletListEl.innerHTML = '';
            if (wallets.length === 0) {
                walletTotalEl.textContent = '';
                walletListEl.innerHTML = '<li class="empty-text">Belum ada wallet.</li>';
            } else {
                const walletsWithBalance = await Promise.all(
                    wallets.map(async (w) => {
                        const balData = await api(`/balance.php?wallet=${encodeURIComponent(w.id)}`, { auth: true });
                        return { ...w, balance: Number(balData.total_balance) || 0 };
                    })
                );

                const totalWalletBalance = walletsWithBalance.reduce((sum, w) => sum + w.balance, 0);
                walletTotalEl.textContent = `Total saldo di semua wallet: ${formatRp(totalWalletBalance)}`;

                walletListEl.innerHTML = '';
                walletsWithBalance.forEach((w) => {
                    const li = document.createElement('li');
                    li.className = 'mini-item';

                    const name = document.createElement('strong');
                    name.textContent = w.wallet;

                    const bal = document.createElement('span');
                    bal.className = 'mini-amount';
                    bal.textContent = formatRp(w.balance);
                    setAmountClass(bal, w.balance);

                    li.append(name, bal);
                    walletListEl.appendChild(li);
                });
            }


            const recentTxs = recentTxData.transactions || [];
            recentListEl.innerHTML = '';
            if (recentTxs.length === 0) {
                recentListEl.innerHTML = '<li class="empty-text">Belum ada transaksi.</li>';
            } else {
                recentTxs.forEach((t) => {
                    const cat = categoryMap.get(Number(t.category_id));
                    const wal = walletMap.get(Number(t.wallet_id));
                    const txType = t.type || (cat ? cat.type : '');
                    const categoryName = t.category || (cat ? cat.category : '-');
                    const walletName = t.wallet || (wal ? wal.wallet : '-');

                    const li = document.createElement('li');
                    li.className = 'mini-item';

                    const left = document.createElement('div');
                    left.className = 'mini-meta';

                    const title = document.createElement('strong');
                    title.textContent = t.note || '(Tanpa catatan)';

                    const detail = document.createElement('small');
                    detail.textContent = `${t.transactions_date || '-'} • ${categoryName} • ${walletName}`;
                    left.append(title, detail);

                    const amount = document.createElement('span');
                    amount.className = `mini-amount ${txType === 'income' ? 'text-income' : txType === 'expense' ? 'text-expense' : ''}`;
                    const prefix = txType === 'income' ? '+' : txType === 'expense' ? '-' : '';
                    amount.textContent = `${prefix}${formatRp(t.amount)}`;

                    li.append(left, amount);
                    recentListEl.appendChild(li);
                });
            }
        } catch (err) {
            errorEl.textContent = err.message || 'Gagal memuat data dashboard.';
        }
    }

    loadDashboard();
});
</script>

<?php
include __DIR__ . '/includes/footer.php';
?>

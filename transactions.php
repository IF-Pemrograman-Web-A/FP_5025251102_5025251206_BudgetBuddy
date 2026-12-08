<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Transactions';
$currentPage = 'transactions';

include __DIR__ . '/includes/header.php';
?>

<h2>Transactions Page</h2>

<strong>Trackback to your latest transactions</strong>
<ul id="transaction-list"></ul>
<p id="transaction-error" role="alert"></p>

<script>
    document.addEventListener('DOMContentLoaded', async () => {
    const list = document.getElementById('transactions-list');
    const errorMessage = document.getElementById('transactions-error');

    try {
        const transactions = await fetchTransactions();

        transactions.forEach(t => {
            const item = document.createElement('li');
            const note = t.note || '(Tanpa catatan)';
            const amount = Number(t.amount).toLocaleString('id-ID');

            item.textContent = `${note} - Rp ${amount}`;
            list.appendChild(item);
        });
    } catch (error) {
        errorMessage.textContent = 'Transaksi gagal dimuat.';
        console.error(error);
    }
    });
</script>

<?php
include __DIR__ . '/includes/footer.php';
?>
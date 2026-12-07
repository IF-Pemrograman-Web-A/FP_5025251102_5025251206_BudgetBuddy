<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/api/balance.php';
require_once __DIR__ . '/api/transactions.php';

$totalBalance = getTotalBalance($conn);
$recent = getRecentTransactions($conn, 5);

$pageTitle = 'Home';
$currentPage = 'home';

include __DIR__ . '/includes/header.php';
?>

<h2>Ringkasan</h2>
<p>Total Saldo: <strong>Rp <?= number_format($totalBalance, 0, ',', '.') ?></strong></p>

<h3>Transaksi Terakhir</h3>
<ul>
    <?php foreach($recent as $t): ?>
        <li> 
            <?= htmlspecialchars($t['description']) ?> - Rp <?= number_format($t['amount'], 0, ',', '.') ?>
        </li>
    <?php endforeach; ?>
</ul>
<?php
include __DIR__ . '/includes/footer.php';
?>
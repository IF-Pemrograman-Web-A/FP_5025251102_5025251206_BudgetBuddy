<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/api/balance.php';
require_once __DIR__ . '/api/transactions.php';

$totalBalance = getTotalBalance($conn);
$recent = getRecentTransactions($conn, 5);

$pageTitle = 'Wallets';
$currentPage = 'wallets';

include __DIR__ . '/includes/header.php';
?>

<h2>Wallets Page</h2>
<p>Here will show the balance of each your wallet</p>

<h3>GoPay</h3>
<p>Total Saldo: <strong>Rp <?= number_format($totalBalance, 0, ',', '.') ?></strong></p>

<h3>Tunai</h3>
<p>Total Saldo: <strong>Rp <?= number_format($totalBalance, 0, ',', '.') ?></strong></p>

<h3>BRI</h3>
<p>Total Saldo: <strong>Rp <?= number_format($totalBalance, 0, ',', '.') ?></strong></p>

<?php
include __DIR__ . '/includes/footer.php';
?>
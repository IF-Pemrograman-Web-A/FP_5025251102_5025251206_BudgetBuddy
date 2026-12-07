<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/api/balance.php';
require_once __DIR__ . '/api/transactions.php';

$totalBalance = getTotalBalance($conn);
$recent = getRecentTransactions($conn, 5);

$pageTitle = 'Transactions';
$currentPage = 'transactions';

include __DIR__ . '/includes/header.php';
?>

<h2>Transactions Page</h2>
<p>Here will show the latest 1 year of your transactions</p>

<?php
include __DIR__ . '/includes/footer.php';
?>
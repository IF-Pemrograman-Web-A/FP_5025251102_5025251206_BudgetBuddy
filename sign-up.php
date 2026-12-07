<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/api/balance.php';
require_once __DIR__ . '/api/transactions.php';

$totalBalance = getTotalBalance($conn);
$recent = getRecentTransactions($conn, 5);

$pageTitle = 'Sign-Up';
$currentPage = 'sign-up';

include __DIR__ . '/includes/header.php';
?>

<h2>Sign-Up Page</h2>
<p>Here will show the sign-up page</p>

<?php
include __DIR__ . '/includes/footer.php';
?>
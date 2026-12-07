<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/api/balance.php';
require_once __DIR__ . '/api/transactions.php';

$totalBalance = getTotalBalance($conn);
$recent = getRecentTransactions($conn, 5);

$pageTitle = 'Sign-In';
$currentPage = 'sign-in';

include __DIR__ . '/includes/header.php';
?>

<h2>Sign-In Page</h2>
<p>Here will show the sign-in page</p>

<?php
include __DIR__ . '/includes/footer.php';
?>
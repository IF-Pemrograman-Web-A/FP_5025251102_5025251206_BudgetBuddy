<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/balance-functions.php';

$totalBalance = getTotalBalance($conn);

$pageTitle = 'Reports';
$currentPage = 'reports';

include __DIR__ . '/includes/header.php';
?>

<h2>Reports Page</h2>
<p>The balance now: <?= htmlspecialchars((string) $totalBalance) ?></p>

<?php include __DIR__ . '/includes/footer.php'; ?>
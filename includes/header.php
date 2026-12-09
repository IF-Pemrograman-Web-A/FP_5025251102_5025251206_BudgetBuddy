<?php

$pageTitle = $pageTitle ?? 'BudgetBuddy - Your Personal Budget Manager';
$currentPage = $currentPage ?? '';

$menu = [
    'home' => ['index.php', 'Home'],
    'transactions' => ['transactions.php', 'Transactions'],
    'wallets' => ['wallets.php', 'Wallet'],
    'reports' => ['reports.php', 'Reports'],
    'sign-in' => ['sign-in.php', 'Sign In'],
    'sign-up' => ['sign-up.php', 'Sign Up'],
    'sign-out' => ['sign-out.php', 'Sign Out'],
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($pageTitle) ?> | BudgetBuddy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    
    <link rel="stylesheet" href="style.css">
    <script src="assets/script.js" defer></script>
</head>
<body>
    <header>
        <h1>BudgetBuddy</h1>
    </header>
    <nav>
        <ul>
            <?php foreach($menu as $key => [$url, $label]): ?>
                <li>
                    <a href="<?= $url ?>" class="<?= $key === $currentPage ? 'active' : '' ?>">
                        <?= $label ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <main></main>
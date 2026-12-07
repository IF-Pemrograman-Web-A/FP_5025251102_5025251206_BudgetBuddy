<?php

$pageTitle = $pageTitle ?? 'BudgetBuddy - Your Personal Budget Manager';
$currentPage = $currentPage ?? '';

$menu = [
    'home' => ['index.php', 'Home'],
    'transactions' => ['transactions.php', 'Transactions'],
    'wallets' => ['wallets.php', 'Wallet'],
    'reports' => ['reports.php', 'Reports'],
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($pageTitle) ?> | BudgetBuddy</title>
    <link rel="stylesheet" href="style.css">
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
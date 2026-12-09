<?php

$pageTitle = $pageTitle ?? 'BudgetBuddy - Your Personal Budget Manager';
$currentPage = $currentPage ?? '';

// Elemen ketiga (opsional) menentukan siapa yang melihat menu itu:
//   'user'  -> hanya setelah login      'guest' -> hanya sebelum login
//   (kosong) -> selalu tampil
// Sign Out bukan tautan, melainkan tombol (lihat di bawah).
$menu = [
    'home'         => ['index.php',        'Home'],
    'transactions' => ['transactions.php', 'Transactions', 'user'],
    'wallets'      => ['wallets.php',      'Wallet',       'user'],
    'reports'      => ['reports.php',      'Reports',      'user'],
    'sign-in'      => ['sign-in.php',      'Sign In',      'guest'],
    'sign-up'      => ['sign-up.php',      'Sign Up',      'guest'],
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
    <!-- auth.js sengaja tanpa defer: menu login/logout harus benar sebelum halaman digambar -->
    <script src="assets/js/auth.js"></script>
    <script src="assets/script.js" defer></script>
</head>
<body>
    <header>
        <h1>BudgetBuddy</h1>
    </header>
    <nav>
        <ul>
            <?php foreach ($menu as $key => $item): ?>
                <li<?= isset($item[2]) ? ' data-auth="' . $item[2] . '"' : '' ?>>
                    <a href="<?= $item[0] ?>" class="<?= $key === $currentPage ? 'active' : '' ?>">
                        <?= $item[1] ?>
                    </a>
                </li>
            <?php endforeach; ?>
            <li data-auth="user">
                <button type="button" id="sign-out-btn">Sign Out</button>
            </li>
        </ul>
    </nav>
    <main></main>
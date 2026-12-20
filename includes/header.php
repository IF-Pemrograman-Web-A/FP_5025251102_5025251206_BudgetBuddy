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
    'categories' => ['categories.php', 'Categories', 'user'],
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
    <link rel="icon" type="image/png" href="https://imgs.search.brave.com/AxG8_8pKEkb_2Fqw18gzWH-Bra-keibk2slMh3s-8sY/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9jZG4t/aWNvbnMtcG5nLm1h/Z25pZmljLmNvbS8y/NTYvMTExOTMvMTEx/OTM5NTAucG5nP3Nl/bXQ9YWlzX3doaXRl/X2xhYmVs">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function () {
            const saved = localStorage.getItem('bb_theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
    <!-- auth.js sengaja tanpa defer: menu login/logout harus benar sebelum halaman digambar -->
    <script src="assets/js/auth.js"></script>
</head>
<body>
    <header>
        <h1>BudgetBuddy</h1>
        <button type="button" id="theme-toggle" class="theme-toggle" aria-label="Toggle dark mode">
            🌙 Dark
        </button>
    </header>
    <script>
        (function () {
            const btn = document.getElementById('theme-toggle');
            if (!btn) return;
            const syncLabel = () => {
                const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                btn.textContent = isDark ? '☀️ Light' : '🌙 Dark';
            };
            syncLabel();
            btn.addEventListener('click', () => {
                const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                if (isDark) {
                    document.documentElement.removeAttribute('data-theme');
                    localStorage.setItem('bb_theme', 'light');
                } else {
                    document.documentElement.setAttribute('data-theme', 'dark');
                    localStorage.setItem('bb_theme', 'dark');
                }
                syncLabel();
            });
        })();
    </script>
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
    <main>
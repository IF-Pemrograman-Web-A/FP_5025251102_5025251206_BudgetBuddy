<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Home';
$currentPage = 'home';

include __DIR__ . '/includes/header.php';
?>

<section data-auth="guest"> 
    <h2>Kelola keuanganmu dengan mudah</h2>
    <p>Catat pemasukan dan pengeluaran, lihat saldo tiap dompet.</p>
    <section class="actions">
        <button>
            <a href="sign-up.php">Daftar akun</a> 
        </button>
        <button>
            <a href="sign-in.php">Buat akun</a>
        </button>
    </section>
</section>


<section data-auth="user">
    <h2>Ringkasan</h2>
    <p>Total saldo: <strong id="balance">Memuat...</strong></p>
    <ul id="recent"></ul>
</section>

<?php
include __DIR__ . '/includes/footer.php';
?>
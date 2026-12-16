<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Home';
$currentPage = 'home';

include __DIR__ . '/includes/header.php';
?>

<!-- START OF LANDING PAGE HTML -->

<section class="landing-section" id="fitur" data-auth="guest">
    <p class="eyebrow">Lebih sadar, lebih teratur</p>
    <h2>Semua keuanganmu, lebih mudah dipahami</h2>
    <p class="section-intro">
        Catat kebiasaan finansialmu dan lihat ke mana uangmu pergi.
        Mulai dari hal kecil, satu transaksi setiap kali.
    </p>

    <section class="feature-list">
        <article class="feature-card">
            <h3>Catat pemasukan dan pengeluaran</h3>
            <p>Simpan transaksi harian agar catatan keuanganmu tidak tercecer.</p>
        </article>

        <article class="feature-card">
            <h3>Pantau saldo tiap dompet</h3>
            <p>Lihat ringkasan saldo dari dompet yang kamu gunakan.</p>
        </article>

        <article class="feature-card">
            <h3>Lihat ringkasan keuangan</h3>
            <p>Periksa kembali pemasukan dan pengeluaranmu dalam satu tampilan.</p>
        </article>

        <article class="feature-card">
            <h3>Kenali kebiasaan belanja</h3>
            <p>Gunakan riwayat transaksi untuk mengetahui pola pengeluaranmu.</p>
        </article>
    </section>
</section>

<section class="landing-section how-it-works" id="cara-kerja" data-auth="guest">
    <p class="eyebrow">Mulai dalam tiga langkah</p>
    <h2>Cara kerjanya sederhana</h2>

    <section class="steps-list">
        <article class="step-card">
            <span class="step-number">01</span>
            <h3>Buat akun</h3>
            <p>Daftar untuk mulai menyimpan catatan keuanganmu.</p>
        </article>

        <article class="step-card">
            <span class="step-number">02</span>
            <h3>Catat transaksi</h3>
            <p>Masukkan pemasukan atau pengeluaran dan pilih dompetnya.</p>
        </article>

        <article class="step-card">
            <span class="step-number">03</span>
            <h3>Pantau ringkasan</h3>
            <p>Lihat saldo dan riwayat transaksi, lalu gunakan informasinya untuk merencanakan langkah berikutnya.</p>
        </article>
    </section>
</section>

<section class="landing-section faq" id="faq" data-auth="guest">
    <p class="eyebrow">Pertanyaan umum</p>
    <h2>Yang mungkin ingin kamu tahu</h2>

    <details>
        <summary>Apakah BudgetBuddy gratis?</summary>
        <p>Untuk sementara iya, kalau udah agak besar nanti bayar.</p>
    </details>

    <details>
        <summary>Apakah saya perlu menghubungkan rekening bank?</summary>
        <p>Sementara tidak, integrasi API ribet, tapi kalau udah agak besar mungkin bisa.</p>
    </details>

    <details>
        <summary>Apakah catatan keuangan saya aman?</summary>
        <p>Jelas aman sekali, tiap user hanya bisa melihat catatan mereka sendiri</p>
    </details>

    <details>
        <summary>Bisakah saya memakai BudgetBuddy lewat ponsel?</summary>
        <p>Platform ini memang dirancang untuk berbagai platform, jadi device apapun bisa</p>
    </details>
</section>

<section class="landing-section developer" id="developer" data-auth="guest">
    <p class="eyebrow">Di balik BudgetBuddy</p>
    <h2>Dibuat untuk membantu mengelola uang dengan lebih sadar</h2>

    <article class="developer-card">
        <h3>rexaeca</h3>
        <p class="developer-role">Dedicated front-end developer</p>
        <p>
            “Saya membuat BudgetBuddy karena ingin pencatatan keuangan terasa
            lebih sederhana dan mudah dilakukan setiap hari.”
        </p>
        <a href="https://github.com/rexaeca">Kenali developer</a>
    </article>

    <article class="developer-card">
        <h3>mindofkaka</h3>
        <p class="developer-role">Dedicated back-end developer</p>
        <p>
            “Sama kaya rexaeca”
        </p>
        <a href="https://github.com/mindofkaka">Kenali developer</a>
    </article>
</section>

<section class="landing-cta" data-auth="guest">
    <h2>Mulai rapikan catatan keuanganmu</h2>
    <p>Buat akun dan mulai dengan mencatat transaksi pertamamu.</p>
    <a class="cta-button" href="sign-up.php">Daftar akun</a>
</section>

<!-- END OF LANDING PAGE HTML -->

<section data-auth="user">
    <h2>Ringkasan</h2>
    <p>Total saldo: <strong id="balance">Memuat...</strong></p>
    <ul id="recent"></ul>
</section>

<?php
include __DIR__ . '/includes/footer.php';
?>
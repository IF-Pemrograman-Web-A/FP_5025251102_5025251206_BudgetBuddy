<?php
$pageTitle   = 'Masuk';
$currentPage = 'sign-in';
include __DIR__ . '/includes/header.php';
?>

<h2>Masuk</h2>

<form id="signin-form" class="auth-form" novalidate>
    <p class="form-error" role="alert"></p>
    <p class="form-info" id="signin-info" hidden></p>

    <div class="form-row">
        <label for="login">Username atau email</label>
        <input id="login" name="login" type="text" autocomplete="username" required>
        <span class="field-error" data-error-for="login"></span>
    </div>

    <div class="form-row">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <span class="field-error" data-error-for="password"></span>
    </div>

    <button type="submit">Masuk</button>
</form>

<p>Belum punya akun? <a href="sign-up.php">Daftar</a></p>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Sudah login -> tidak perlu di sini
    if (Auth.getToken()) { location.replace('index.php'); return; }

    const params = new URLSearchParams(location.search);
    const info = document.getElementById('signin-info');
    if (params.has('expired')) {
        info.textContent = 'Sesi berakhir. Silakan masuk lagi.';
        info.hidden = false;
    }

    bindForm(document.getElementById('signin-form'), async ({ login, password }) => {
        await signIn(login.trim(), password);
        location.href = 'index.php';
    });
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
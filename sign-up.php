<?php
$pageTitle   = 'Daftar';
$currentPage = 'sign-up';
include __DIR__ . '/includes/header.php';
?>

<h2>Daftar</h2>

<form id="signup-form" class="auth-form" novalidate>
    <p class="form-error" role="alert"></p>

    <div class="form-row">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" autocomplete="username"
               minlength="3" maxlength="50" pattern="[A-Za-z0-9_]+" required>
        <small>3-50 karakter: huruf, angka, dan underscore.</small>
        <span class="field-error" data-error-for="username"></span>
    </div>

    <div class="form-row">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" autocomplete="email" maxlength="100" required>
        <span class="field-error" data-error-for="email"></span>
    </div>

    <div class="form-row">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="new-password"
               minlength="8" maxlength="72" required>
        <small>Minimal 8 karakter.</small>
        <span class="field-error" data-error-for="password"></span>
    </div>

    <div class="form-row">
        <label for="confirm_password">Ulangi password</label>
        <input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" required>
        <span class="field-error" data-error-for="confirm_password"></span>
    </div>

    <button type="submit">Buat akun</button>
</form>

<p>Sudah punya akun? <a href="sign-in.php">Masuk</a></p>

<script>
document.addEventListener('DOMContentLoaded', () => {
    if (Auth.getToken()) { location.replace('index.php'); return; }

    bindForm(document.getElementById('signup-form'), async (values) => {
        if (values.password !== values.confirm_password) {
            throw new ApiError(422, {
                error: 'Data tidak valid',
                fields: { confirm_password: 'Password tidak sama' },
            });
        }

        const username = values.username.trim();
        await signUp({ username, email: values.email.trim(), password: values.password });

        // Akun jadi -> langsung masuk. Kalau gagal, arahkan ke halaman masuk.
        try {
            await signIn(username, values.password);
            location.href = 'index.php';
        } catch {
            location.href = 'sign-in.php';
        }
    });
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
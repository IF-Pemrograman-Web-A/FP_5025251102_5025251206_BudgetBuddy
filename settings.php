<?php
$pageTitle   = 'Profil';
$currentPage = 'profile';
include __DIR__ . '/includes/header.php';
?>

<h2>Profil</h2>

<p id="profile-status">Memuat profil...</p>

<dl id="profile" hidden>
    <dt>Username</dt>
    <dd data-field="username"></dd>
    <dt>Email</dt>
    <dd data-field="email"></dd>
    <dt>Bergabung sejak</dt>
    <dd data-field="created_at"></dd>
</dl>

<script>
    document.addEventListener('DOMContentLoaded', async () => {
        if (!requireLogin()) return;

        const status = document.getElementById('profile-status');
        try {
            const user = await getCurrentUser();

            // MySQL: "2026-12-07 11:59:46"
            user.created_at = new Date(user.created_at.replace(' ', 'T')).toLocaleDateString('id-ID', { dateStyle: 'long' });

            document.querySelectorAll('#profile [data-field]').forEach((el) => {
                el.textContent = user[el.dataset.field];   // textContent: aman dari XSS
            });
            document.getElementById('profile').hidden = false;
            status.hidden = true;
        } catch (err) {
            // 401 sudah mengarahkan ke halaman masuk; ini untuk error lain
            status.textContent = err.message;
        }
    });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
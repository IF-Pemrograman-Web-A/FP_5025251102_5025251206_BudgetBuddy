<?php
$pageTitle   = 'Daftar';
$currentPage = 'sign-up';
include __DIR__ . '/includes/header.php';
?>

<div id="signup-root"></div>

<script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
<script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

<script type="text/babel">
const { useState, useEffect } = React;

function SignUpPage() {
    const [username, setUsername] = useState('');
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [confirmPassword, setConfirmPassword] = useState('');
    const [formError, setFormError] = useState('');
    const [fieldErrors, setFieldErrors] = useState({});
    const [submitting, setSubmitting] = useState(false);

    useEffect(() => {
        if (Auth.getToken()) {
            location.replace('index.php');
        }
    }, []);

    async function handleSubmit(e) {
        e.preventDefault();
        setFormError('');
        setFieldErrors({});

        if (password !== confirmPassword) {
            setFormError('Data tidak valid');
            setFieldErrors({ confirm_password: 'Password tidak sama' });
            return;
        }

        setSubmitting(true);
        const trimmedUsername = username.trim();

        try {
            await signUp({
                username: trimmedUsername,
                email: email.trim(),
                password,
            });

            // Akun jadi -> langsung masuk. Kalau gagal, arahkan ke halaman masuk.
            try {
                await signIn(trimmedUsername, password);
                location.href = 'index.php';
            } catch {
                location.href = 'sign-in.php';
            }
        } catch (err) {
            if (err instanceof ApiError) {
                setFormError(err.message || 'Terjadi kesalahan');
                setFieldErrors(err.fields || {});
            } else {
                setFormError('Terjadi kesalahan');
            }
        } finally {
            setSubmitting(false);
        }
    }

    return (
        <>
            <h2 className="fw-bold text-center text-primary text-align">Daftar</h2>

            <form id="signup-form" className="auth-form" onSubmit={handleSubmit} noValidate>
                <p className="form-error" role="alert">{formError}</p>

                <div className="form-row">
                    <label htmlFor="username">Username</label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        autoComplete="username"
                        minLength={3}
                        maxLength={50}
                        pattern="[A-Za-z0-9_]+"
                        value={username}
                        onChange={(e) => setUsername(e.target.value)}
                        aria-invalid={fieldErrors.username ? 'true' : undefined}
                        required
                    />
                    <small>3-50 karakter: huruf, angka, dan underscore.</small>
                    <span className="field-error" data-error-for="username">{fieldErrors.username || ''}</span>
                </div>

                <div className="form-row">
                    <label htmlFor="email">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        autoComplete="email"
                        maxLength={100}
                        value={email}
                        onChange={(e) => setEmail(e.target.value)}
                        aria-invalid={fieldErrors.email ? 'true' : undefined}
                        required
                    />
                    <span className="field-error" data-error-for="email">{fieldErrors.email || ''}</span>
                </div>

                <div className="form-row">
                    <label htmlFor="password">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autoComplete="new-password"
                        minLength={8}
                        maxLength={72}
                        value={password}
                        onChange={(e) => setPassword(e.target.value)}
                        aria-invalid={fieldErrors.password ? 'true' : undefined}
                        required
                    />
                    <small>Minimal 8 karakter.</small>
                    <span className="field-error" data-error-for="password">{fieldErrors.password || ''}</span>
                </div>

                <div className="form-row">
                    <label htmlFor="confirm_password">Ulangi password</label>
                    <input
                        id="confirm_password"
                        name="confirm_password"
                        type="password"
                        autoComplete="new-password"
                        value={confirmPassword}
                        onChange={(e) => setConfirmPassword(e.target.value)}
                        aria-invalid={fieldErrors.confirm_password ? 'true' : undefined}
                        required
                    />
                    <span className="field-error" data-error-for="confirm_password">
                        {fieldErrors.confirm_password || ''}
                    </span>
                </div>

                <button type="submit" disabled={submitting}>
                    {submitting ? 'Memproses...' : 'Buat akun'}
                </button>
            </form>

            <p className="text-center">
                Sudah punya akun? <a href="sign-in.php">Masuk</a>
            </p>
        </>
    );
}

function mountSignUp() {
    const rootEl = document.getElementById('signup-root');
    if (rootEl) {
        ReactDOM.createRoot(rootEl).render(<SignUpPage />);
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountSignUp);
} else {
    mountSignUp();
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
<?php
$pageTitle   = 'Masuk';
$currentPage = 'sign-in';
include __DIR__ . '/includes/header.php';
?>

<div id="signin-root"></div>

<script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
<script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

<script type="text/babel">
const { useState, useEffect } = React;

function SignInPage() {
    const [login, setLogin] = useState('');
    const [password, setPassword] = useState('');
    const [formError, setFormError] = useState('');
    const [fieldErrors, setFieldErrors] = useState({});
    const [infoMessage, setInfoMessage] = useState('');
    const [submitting, setSubmitting] = useState(false);

    useEffect(() => {
        // Sudah login -> tidak perlu di sini
        if (Auth.getToken()) {
            location.replace('index.php');
            return;
        }

        const params = new URLSearchParams(location.search);
        if (params.has('expired')) {
            setInfoMessage('Sesi berakhir. Silakan masuk lagi.');
        }
    }, []);

    async function handleSubmit(e) {
        e.preventDefault();
        setFormError('');
        setFieldErrors({});
        setSubmitting(true);

        try {
            await signIn(login.trim(), password);
            location.href = 'index.php';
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
            <h2 className="fw-bold text-center text-primary text-align">Masuk</h2>

            <form id="signin-form" className="auth-form" onSubmit={handleSubmit} noValidate>
                <p className="form-error" role="alert">{formError}</p>
                <p className="form-info" id="signin-info" hidden={!infoMessage}>{infoMessage}</p>

                <div className="form-row">
                    <label htmlFor="login">Username atau email</label>
                    <input
                        id="login"
                        name="login"
                        type="text"
                        autoComplete="username"
                        value={login}
                        onChange={(e) => setLogin(e.target.value)}
                        aria-invalid={fieldErrors.login ? 'true' : undefined}
                        required
                    />
                    <span className="field-error" data-error-for="login">{fieldErrors.login || ''}</span>
                </div>

                <div className="form-row">
                    <label htmlFor="password">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autoComplete="current-password"
                        value={password}
                        onChange={(e) => setPassword(e.target.value)}
                        aria-invalid={fieldErrors.password ? 'true' : undefined}
                        required
                    />
                    <span className="field-error" data-error-for="password">{fieldErrors.password || ''}</span>
                </div>

                <button type="submit" disabled={submitting}>
                    {submitting ? 'Memproses...' : 'Masuk'}
                </button>
            </form>

            <p className="text-center">
                Belum punya akun? <a href="sign-up.php">Daftar</a>
            </p>
        </>
    );
}

function mountSignIn() {
    const rootEl = document.getElementById('signin-root');
    if (rootEl) {
        ReactDOM.createRoot(rootEl).render(<SignInPage />);
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountSignIn);
} else {
    mountSignIn();
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
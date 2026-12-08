<?php
/**
 * POST /login.php  -> sign-in, mengembalikan JWT
 * Body: { "login": "username atau email", "password": "..." }
 */
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/config.php';   // menghasilkan $conn (mysqli)
require_once __DIR__ . '/../includes/jwt.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    json_response(405, ['error' => 'Method tidak diizinkan']);
}

// Hash bcrypt palsu: supaya waktu respon sama baik user ada maupun tidak
const DUMMY_HASH = '$2y$10$OLnJsKmF0J7dqV0A84AZfudRfLjzD4VHbNr3V0hPvHN.C/iuV3oyi';

$in       = get_json_body();
$login    = strtolower(trim(field($in, 'login') ?? ''));
$password = field($in, 'password') ?? '';

if ($login === '' || $password === '') {
    json_response(422, ['error' => 'login dan password wajib diisi']);
}

$user = db_one($conn,
    'SELECT id, username, email, password_hash, token_version FROM users
     WHERE username = ? OR email = ? LIMIT 1',
    'ss', [$login, $login]
);

$valid = password_verify($password, $user['password_hash'] ?? DUMMY_HASH);

if (!$user || !$valid) {
    // Pesan sengaja sama, supaya tidak bisa dipakai menebak akun yang terdaftar
    json_response(401, ['error' => 'Username/email atau password salah']);
}

json_response(200, [
    'token'      => issue_token((int) $user['id'], (int) $user['token_version']),
    'token_type' => 'Bearer',
    'expires_in' => jwt_ttl(),
    'user'       => [
        'id'       => (int) $user['id'],
        'username' => $user['username'],
        'email'    => $user['email'],
    ],
]);
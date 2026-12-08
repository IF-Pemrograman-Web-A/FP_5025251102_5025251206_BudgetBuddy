<?php
/**
 * Endpoint user
 *   POST /users.php   -> sign-up (buat user baru)
 *   GET  /users.php   -> ambil profil user yang sedang login   (butuh token)
 *   PUT  /users.php   -> ubah username / email / password       (butuh token)
 */
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/config.php';  
require_once __DIR__ . '/../includes/jwt.php';

switch ($_SERVER['REQUEST_METHOD']) {
    case 'POST': createUser($conn); break;
    case 'GET':  getUser($conn);    break;
    case 'PUT':  updateUser($conn); break;
    default:
        header('Allow: GET, POST, PUT');
        json_response(405, ['error' => 'Method tidak diizinkan']);
}

/* ---------- Validasi ---------- */

function validateUsername(string $v): ?string
{
    return preg_match('/^[A-Za-z0-9_]{3,50}$/', $v)
        ? null : 'Username 3-50 karakter, hanya huruf, angka, dan underscore';
}

function validateEmail(string $v): ?string
{
    return (strlen($v) <= 100 && filter_var($v, FILTER_VALIDATE_EMAIL))
        ? null : 'Format email tidak valid';
}

function validatePassword(string $v): ?string
{
    // bcrypt hanya memakai 72 byte pertama, jadi batasi di situ
    return (strlen($v) >= 8 && strlen($v) <= 72)
        ? null : 'Password 8-72 karakter';
}

/* ---------- Helper data ---------- */

function findUser(mysqli $conn, int $id): ?array
{
    $user = db_one($conn,
        'SELECT id, username, email, created_at FROM users WHERE id = ?',
        'i', [$id]
    );
    if ($user) {
        $user['id'] = (int) $user['id'];
    }
    return $user;
}

// Error 1062 = duplicate entry (pelanggaran UNIQUE)
function isDuplicate(mysqli_sql_exception $e): bool
{
    return $e->getCode() === 1062;
}

function duplicateMessage(mysqli_sql_exception $e): string
{
    $msg = $e->getMessage();
    if (strpos($msg, 'uq_users_email') !== false)    return 'Email sudah terdaftar';
    if (strpos($msg, 'uq_users_username') !== false) return 'Username sudah dipakai';
    return 'Username atau email sudah terdaftar';
}

// Wallet & kategori bawaan untuk user baru
function seedUserDefaults(mysqli $conn, int $userId): void
{
    $wallets = ['Cash', 'Bank', 'E-Wallet'];
    $categories = [
        ['Gaji', 'income'], ['Bonus', 'income'], ['Lainnya', 'income'],
        ['Makanan', 'expense'], ['Transport', 'expense'], ['Tagihan', 'expense'],
        ['Hiburan', 'expense'], ['Lainnya', 'expense'],
    ];

    $w = $conn->prepare('INSERT INTO wallet (user_id, wallet) VALUES (?, ?)');
    foreach ($wallets as $name) {
        $w->bind_param('is', $userId, $name);
        $w->execute();
    }
    $w->close();

    $c = $conn->prepare('INSERT INTO category (user_id, category, type) VALUES (?, ?, ?)');
    foreach ($categories as [$name, $type]) {
        $c->bind_param('iss', $userId, $name, $type);
        $c->execute();
    }
    $c->close();
}

/* ---------- POST: sign-up ---------- */

function createUser(mysqli $conn): void
{
    $in       = get_json_body();
    $username = trim(field($in, 'username') ?? '');
    $email    = strtolower(trim(field($in, 'email') ?? ''));
    $password = field($in, 'password') ?? '';

    $errors = array_filter([
        'username' => validateUsername($username),
        'email'    => validateEmail($email),
        'password' => validatePassword($password),
    ]);
    if ($errors) {
        json_response(422, ['error' => 'Data tidak valid', 'fields' => $errors]);
    }

    try {
        $conn->begin_transaction();

        db_run($conn,
            'INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)',
            'sss', [$username, $email, password_hash($password, PASSWORD_DEFAULT)]
        )->close();
        $userId = (int) $conn->insert_id;

        seedUserDefaults($conn, $userId);
        $conn->commit();
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        if (isDuplicate($e)) {
            json_response(409, ['error' => duplicateMessage($e)]);
        }
        throw $e;
    }

    json_response(201, ['user' => findUser($conn, $userId)]);
}

/* ---------- GET: profil user yang login ---------- */

function getUser(mysqli $conn): void
{
    $userId = require_auth($conn);

    $user = findUser($conn, $userId);
    if (!$user) {
        json_response(404, ['error' => 'User tidak ditemukan']);
    }
    json_response(200, ['user' => $user]);
}

/* ---------- PUT: update user ---------- */

function updateUser(mysqli $conn): void
{
    $userId = require_auth($conn);
    $in     = get_json_body();

    $sets = [];
    $types = '';
    $params = [];
    $errors = [];
    $passwordChanged = false;

    if (array_key_exists('username', $in)) {
        $username = trim(field($in, 'username') ?? '');
        if ($err = validateUsername($username)) {
            $errors['username'] = $err;
        } else {
            $sets[] = 'username = ?'; $types .= 's'; $params[] = $username;
        }
    }

    if (array_key_exists('email', $in)) {
        $email = strtolower(trim(field($in, 'email') ?? ''));
        if ($err = validateEmail($email)) {
            $errors['email'] = $err;
        } else {
            $sets[] = 'email = ?'; $types .= 's'; $params[] = $email;
        }
    }

    // Ganti password: wajib kirim current_password + new_password
    if (array_key_exists('new_password', $in)) {
        $current = field($in, 'current_password') ?? '';
        $new     = field($in, 'new_password') ?? '';

        $row = db_one($conn, 'SELECT password_hash FROM users WHERE id = ?', 'i', [$userId]);
        if (!$row) {
            json_response(404, ['error' => 'User tidak ditemukan']);
        }

        if (!password_verify($current, $row['password_hash'])) {
            $errors['current_password'] = 'Password saat ini salah';
        } elseif ($err = validatePassword($new)) {
            $errors['new_password'] = $err;
        } else {
            $sets[] = 'password_hash = ?'; $types .= 's';
            $params[] = password_hash($new, PASSWORD_DEFAULT);
            // Naikkan versi: semua token lama (termasuk yang mungkin dicuri) langsung mati
            $sets[] = 'token_version = token_version + 1';
            $passwordChanged = true;
        }
    }

    if ($errors) {
        json_response(422, ['error' => 'Data tidak valid', 'fields' => $errors]);
    }
    if (!$sets) {
        json_response(400, ['error' => 'Tidak ada field yang diubah (username, email, new_password)']);
    }

    try {
        $types .= 'i';
        $params[] = $userId;
        db_run($conn, 'UPDATE users SET ' . implode(', ', $sets) . ' WHERE id = ?', $types, $params)->close();
    } catch (mysqli_sql_exception $e) {
        if (isDuplicate($e)) {
            json_response(409, ['error' => duplicateMessage($e)]);
        }
        throw $e;
    }

    $response = ['user' => findUser($conn, $userId)];

    // Token yang dipakai request ini sudah tidak berlaku, beri token baru agar sesi lanjut
    if ($passwordChanged) {
        $row = db_one($conn, 'SELECT token_version FROM users WHERE id = ?', 'i', [$userId]);
        $response['token']      = issue_token($userId, (int) $row['token_version']);
        $response['token_type'] = 'Bearer';
        $response['expires_in'] = jwt_ttl();
    }

    json_response(200, $response);
}
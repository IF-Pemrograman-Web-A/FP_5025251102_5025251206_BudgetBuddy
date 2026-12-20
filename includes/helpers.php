<?php
// Helper umum untuk endpoint JSON.
// Di-require PERTAMA (sebelum config.php), supaya error koneksi database
// juga keluar sebagai JSON 500, bukan teks/warning PHP.

header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0');

// mysqli melempar mysqli_sql_exception saat error (default di PHP 8.1+, ini untuk versi lama)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Error yang tidak tertangani -> 500 generik (detail hanya masuk error log server)
set_exception_handler(function (Throwable $e) {
    error_log((string) $e);
    json_response(500, ['error' => 'Terjadi kesalahan pada server']);
});

function json_response(int $status, array $data = []): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// Baca body JSON request, hasilnya array asosiatif.
function get_json_body(): array
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (!is_array($data)) {
        json_response(400, ['error' => 'Body harus berupa JSON object yang valid']);
    }
    return $data;
}

// Ambil field string dari input, null kalau tidak ada / bukan string.
function field(array $input, string $key): ?string
{
    return (isset($input[$key]) && is_string($input[$key])) ? $input[$key] : null;
}

/* ---------- Helper mysqli ---------- */

// Prepare + bind + execute. $types contoh: 'ssi' (s=string, i=integer, d=double)
function db_run(mysqli $conn, string $sql, string $types = '', array $params = []): mysqli_stmt
{
    $stmt = $conn->prepare($sql);
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt;
}

// Ambil satu baris (array asosiatif) atau null.
function db_one(mysqli $conn, string $sql, string $types = '', array $params = []): ?array
{
    $stmt = db_run($conn, $sql, $types, $params);
    $row  = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

/* ---------- Auth ---------- */

function get_bearer_token(): ?string
{
    $header = $_SERVER['HTTP_AUTHORIZATION']
        ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
        ?? '';

    if ($header === '' && function_exists('getallheaders')) {
        foreach (getallheaders() as $name => $value) {
            if (strtolower($name) === 'authorization') {
                $header = $value;
                break;
            }
        }
    }

    return preg_match('/^Bearer\s+(.+)$/i', $header, $m) ? trim($m[1]) : null;
}

// Wajib login. Mengembalikan id user dari token, atau langsung 401.
// Selain tanda tangan & masa berlaku, versi token harus sama dengan
// users.token_version di database (itulah yang membuat logout bisa bekerja).
function require_auth(mysqli $conn): int
{
    $token   = get_bearer_token();
    $payload = $token ? jwt_decode($token) : null;

    if ($payload && isset($payload['sub'], $payload['ver'])) {
        $row = db_one($conn, 'SELECT token_version FROM users WHERE id = ?', 'i', [(int) $payload['sub']]);
        if ($row && (int) $row['token_version'] === (int) $payload['ver']) {
            return (int) $payload['sub'];
        }
    }

    header('WWW-Authenticate: Bearer');
    json_response(401, ['error' => 'Token tidak ada, tidak valid, sudah logout, atau sudah kedaluwarsa']);
}

// TRANSAKSI
function getTransactionRows(
    mysqli $conn,
    string $sql,
    string $types,
    array $params
): array {
    $stmt = db_run($conn, $sql, $types, $params);
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $rows;
}

// HELPER TO SAVE PHOTO
function saveTransactionImage(): ?string
{
    if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES['image'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        json_response(400, ['error' => 'Upload foto gagal.']);
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        json_response(422, ['error' => 'Ukuran foto maksimal 5 MB.']);
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($extensions[$mime])) {
        json_response(422, ['error' => 'Format foto harus JPG, PNG, atau WebP.']);
    }

    // Folder upload
    $uploadDir = dirname(__DIR__) . '/uploads/transactions';

    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            error_log("Failed to create upload directory: " . $uploadDir);
            json_response(500, ['error' => 'Folder upload tidak dapat dibuat.']);
        }
    }

    if (!is_writable($uploadDir)) {
        error_log("Upload directory is not writable: " . $uploadDir);
        json_response(500, ['error' => 'Folder upload tidak memiliki izin tulis.']);
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    $destination = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        error_log("move_uploaded_file failed. Temp: {$file['tmp_name']}, Destination: {$destination}");
        json_response(500, ['error' => 'Foto tidak berhasil disimpan.']);
    }

    return 'uploads/transactions/' . $filename;
}
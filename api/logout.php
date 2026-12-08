<?php
/**
 * POST /logout.php  -> logout (butuh token)
 * Menaikkan users.token_version, sehingga SEMUA token lama milik user ini
 * (di semua perangkat) langsung tidak berlaku.
 */
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/config.php';   // menghasilkan $conn (mysqli)
require_once __DIR__ . '/../includes/jwt.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    json_response(405, ['error' => 'Method tidak diizinkan']);
}

$userId = require_auth($conn);

db_run($conn,
    'UPDATE users SET token_version = token_version + 1 WHERE id = ?',
    'i', [$userId]
)->close();

json_response(200, ['message' => 'Logout berhasil. Semua token lama sudah tidak berlaku']);
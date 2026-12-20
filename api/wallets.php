<?php 

require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/jwt.php';

$userId = require_auth($conn);

switch($_SERVER['REQUEST_METHOD']) {
    case 'GET': getWallets($conn, $userId); break;
    case 'POST': createWallet($conn, $userId); break;
    case 'PUT': updateWallet($conn, $userId); break;
    case 'DELETE': deleteWallet($conn, $userId); break;
    default:
        header('Allow: GET, POST, PUT, DELETE');
        json_response(405, ['error' => 'Method tidak diizinkan']);
}

function getWallets(mysqli $conn, int $userId): void
{
    $stmt = db_run($conn, 'SELECT id, wallet, balance FROM wallet WHERE user_id = ?', 'i', [$userId]);

    $result = $stmt->get_result();
    $wallets = [];

    while ($row = $result->fetch_assoc()) {
        $wallets[] = [
            'id' => (int) $row['id'],
            'wallet' => $row['wallet'],
        ];
    }

    $stmt->close();
    json_response(200, ['wallets' => $wallets]);
}

function createWallet(mysqli $conn, int $userId): void
{
    $in = get_json_body();
    $wallet = trim(field($in, 'wallet') ?? '');

    if ($wallet === '') {
        json_response(422, ['error' => 'Nama wallet wajib diisi']);
    }

    db_run($conn,
        'INSERT INTO wallet (user_id, wallet, balance) VALUES (?, ?, 0)',
        'is',
        [$userId, $wallet]
    )->close();

    json_response(201, ['message' => 'Wallet berhasil dibuat']);
}

function updateWallet(mysqli $conn, int $userId): void
{
    $in = get_json_body();
    $walletId = filter_var($in['id'] ?? null, FILTER_VALIDATE_INT);
    $wallet = trim(field($in, 'wallet') ?? '');

    if (!$walletId || $walletId <= 0 || $wallet === '') {
        json_response(422, ['error' => 'ID wallet dan nama wallet wajib diisi']);
    }

    db_run($conn,
        'UPDATE wallet SET wallet = ? WHERE id = ? AND user_id = ?',
        'sii', [$wallet, $walletId, $userId]
    )->close();

    json_response(200, ['message' => 'Wallet berhasil diperbarui']);
}

function deleteWallet(mysqli $conn, int $userId): void
{
    $in = get_json_body();
    $walletId = filter_var($in['id'] ?? null, FILTER_VALIDATE_INT);

    if (!$walletId || $walletId <= 0) {
        json_response(422, ['error' => 'ID wallet wajib diisi']);
    }

    db_run($conn,
        'DELETE FROM wallet WHERE id = ? AND user_id = ?',
        'ii', [$walletId, $userId]
    )->close();

    json_response(200, ['message' => 'Wallet berhasil dihapus']);
}
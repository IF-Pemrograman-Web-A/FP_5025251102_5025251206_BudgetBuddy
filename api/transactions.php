<?php 

require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/jwt.php';

$userId = require_auth($conn);

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST' && ($_POST['_method'] ?? '') === 'PUT') {
    $method = 'PUT';
}

switch ($method) {
    case 'GET': 
        if (isset($_GET['latest'])) {
            getLatestTransactions($conn, $userId, (int) $_GET['latest']);
        } elseif (isset($_GET['start_date'], $_GET['end_date'])) {
            $startDate = $_GET['start_date'];
            $endDate = $_GET['end_date'];

            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate) ||
                !preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate) ||
                $startDate > $endDate) {
                json_response(422, ['error' => 'Rentang tanggal tidak valid']);
            }

            getTransactionByDate($conn, $userId, $startDate, $endDate);
        } elseif (isset($_GET['type'])) {
            getTransactionByType($conn, $userId, $_GET['type']);
        } elseif (isset($_GET['category'])) {
            getTransactionByCategory($conn, $userId, (int) $_GET['category']);
        } elseif (isset($_GET['wallet'])) {
            getTransactionByWallet($conn, $userId, (int) $_GET['wallet']);
        } else {
            getAllTransactions($conn, $userId);
        }
        break;
    case 'POST': createTransaction($conn, $userId); break;
    case 'PUT':  updateTransaction($conn, $userId); break;
    case 'DELETE': deleteTransaction($conn); break;
    default:
        header('Allow: GET, POST, PUT, DELETE');
        json_response(405, ['error' => 'Method tidak diizinkan']);
}

function createTransaction(mysqli $conn, int $userId): void
{
    $in = $_POST ?: get_json_body();

    $note = trim((string) ($in['note'] ?? ''));
    $amount = $in['amount'] ?? null;
    $date = $in['transactions_date'] ?? null;
    $categoryId = filter_var($in['category_id'] ?? null, FILTER_VALIDATE_INT);
    $walletId = filter_var($in['wallet_id'] ?? null, FILTER_VALIDATE_INT);

    if (
        !is_numeric($amount) || (float) $amount <= 0 ||
        !$date || $categoryId === false || $categoryId === null ||
        $walletId === false || $walletId === null || $note === ''
    ) {
        json_response(422, ['error' => 'Jumlah, tanggal, kategori, wallet, dan catatan wajib diisi.']);
    }

    $imagePath = saveTransactionImage();

    db_run(
        $conn,
        'INSERT INTO transactions
            (user_id, amount, transactions_date, category_id, wallet_id, note, image_path)
         VALUES (?, ?, ?, ?, ?, ?, ?)',
        'idsiiss',
        [$userId, (float) $amount, $date, $categoryId, $walletId, $note, $imagePath]
    )->close();

    json_response(201, ['message' => 'Transaksi berhasil dibuat', 'image_path' => $imagePath]);
}

function getAllTransactions(mysqli $conn, int $userId): void
{
    $transactions = getTransactionRows(
        $conn,
        'SELECT id, note, amount, transactions_date, category, wallet, type
         FROM v_transactions
         WHERE user_id = ?
         ORDER BY transactions_date DESC',
        'i',
        [$userId]
    );

    json_response(200, ['transactions' => $transactions]);
}

function getTransactionByDate(mysqli $conn, int $userId, string $startDate, string $endDate): void
{
    $transactions = getTransactionRows(
        $conn,
        'SELECT id, note, amount, transactions_date, category, wallet, type
         FROM v_transactions
         WHERE user_id = ? AND transactions_date BETWEEN ? AND ?
         ORDER BY transactions_date DESC',
        'iss',
        [$userId, $startDate, $endDate]
    );

    json_response(200, ['transactions' => $transactions]);
}

function getTransactionByType(mysqli $conn, int $userId, string $type): void
{
    $transactions = getTransactionRows(
        $conn,
        'SELECT id, note, amount, transactions_date, category, wallet, type
         FROM v_transactions
         WHERE user_id = ? AND type = ?',
        'is',
        [$userId, $type]
    );

    json_response(200, ['transactions' => $transactions]);
}

function getTransactionByCategory(mysqli $conn, int $userId, int $category): void
{
    $transactions = getTransactionRows(
        $conn,
        'SELECT id, note, amount, transactions_date, category_id, wallet_id
         FROM transactions
         WHERE user_id = ? AND category_id = ?',
        'ii',
        [$userId, $category]
    );

    json_response(200, ['transactions' => $transactions]);
}

function getTransactionByWallet(mysqli $conn, int $userId, int $wallet): void
{
    $transactions = getTransactionRows(
        $conn,
        'SELECT id, note, amount, transactions_date, category_id, wallet_id
         FROM transactions
         WHERE user_id = ? AND wallet_id = ?',
        'ii',
        [$userId, $wallet]
    );

    json_response(200, ['transactions' => $transactions]);
}

function getLatestTransactions(mysqli $conn, int $userId, int $limit): void
{
    if($limit <= 0) {
        json_response(422, ['error' => 'Limit tidak boleh 0']);
    }

    $transactions = getTransactionRows(
        $conn,
        'SELECT id, note, amount, transactions_date, category_id, wallet_id
         FROM transactions
         WHERE user_id = ?
         ORDER BY transactions_date DESC
         LIMIT ?',
        'ii',
        [$userId, $limit]
    );

    json_response(200, ['transactions' => $transactions]);
}

function updateTransaction(mysqli $conn, int $userId): void
{
    $in = $_POST ?: get_json_body();

    $transactionId = filter_var($in['id'] ?? null, FILTER_VALIDATE_INT);
    $amount = $in['amount'] ?? null;
    $date = $in['transactions_date'] ?? null;
    $categoryId = filter_var($in['category_id'] ?? null, FILTER_VALIDATE_INT);
    $walletId = filter_var($in['wallet_id'] ?? null, FILTER_VALIDATE_INT);
    $note = trim((string) ($in['note'] ?? ''));

    if (
        !$transactionId || !is_numeric($amount) || (float) $amount <= 0 ||
        !$date || $categoryId === false || $categoryId === null ||
        $walletId === false || $walletId === null || $note === ''
    ) {
        json_response(422, ['error' => 'Data transaksi tidak valid.']);
    }

    $imagePath = saveTransactionImage();

    if ($imagePath !== null) {
        db_run(
            $conn,
            'UPDATE transactions
             SET amount = ?, transactions_date = ?, category_id = ?, wallet_id = ?, note = ?, image_path = ?
             WHERE id = ? AND user_id = ?',
            'dsiissii',
            [(float) $amount, $date, $categoryId, $walletId, $note, $imagePath, $transactionId, $userId]
        )->close();
    } else {
        db_run(
            $conn,
            'UPDATE transactions
             SET amount = ?, transactions_date = ?, category_id = ?, wallet_id = ?, note = ?
             WHERE id = ? AND user_id = ?',
            'dsiisii',
            [(float) $amount, $date, $categoryId, $walletId, $note, $transactionId, $userId]
        )->close();
    }

    json_response(200, ['message' => 'Transaksi berhasil diperbarui']);
}

function deleteTransaction(mysqli $conn): void
{
    $userId = require_auth($conn);

    $in = get_json_body();
    $transactionId = filter_var($in['id'] ?? null, FILTER_VALIDATE_INT);

    if (!is_numeric($transactionId)) {
        json_response(422, ['error' => 'ID transaksi wajib diisi']);
    }

    db_run($conn,
        'DELETE FROM transactions WHERE id = ? AND user_id = ?',
        'ii', [$transactionId, $userId]
    )->close();

    json_response(200, ['message' => 'Transaksi berhasil dihapus']);
}


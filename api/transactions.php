<?php 

require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/jwt.php';

$userId = require_auth($conn);

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET': 
        if (isset($_GET['latest'])) {
            getLatestTransactions($conn, $userId, (int) $_GET['latest']);
        } elseif (isset($_GET['date'])) {
            getTransactionByDate($conn, $userId, $_GET['date']);
        } elseif (isset($_GET['type'])) {
            getTransactionByType($conn, $userId, $_GET['type']);
        } elseif (isset($_GET['category_id'])) {
            getTransactionByCategory($conn, $userId, (int) $_GET['category_id']);
        } elseif (isset($_GET['wallet_id'])) {
            getTransactionByWallet($conn, $userId, (int) $_GET['wallet_id']);
        } else {
            getAllTransactions($conn, $userId);
        }
        break;
    case 'POST': createTransaction($conn); break;
    case 'PUT':  updateTransaction($conn); break;
    case 'DELETE': deleteTransaction($conn); break;
    default:
        header('Allow: GET, POST, PUT');
        json_response(405, ['error' => 'Method tidak diizinkan']);
}

function createTransaction(mysqli $conn): void
{
    $userId = require_auth($conn);

    $in = get_json_body();
    $note = trim(field($in, 'note') ?? '');
    $amount = $in['amount'] ?? null;
    $date = field($in, 'transactions_date');
    $categoryId = filter_var($in['category_id'] ?? null, FILTER_VALIDATE_INT);
    $walletId = filter_var($in['wallet_id'] ?? null, FILTER_VALIDATE_INT);

    if (
        !is_numeric($amount) || (float) $amount <= 0 ||
        !$date || $categoryId === false || $categoryId === null ||
        $walletId === false || $walletId === null
    ) {
        json_response(422, ['error' => 'Jumlah, tanggal, kategori, dan wallet wajib diisi']);
    }

    db_run($conn,
        'INSERT INTO transactions
            (user_id, amount, transactions_date, category_id, wallet_id, note)
        VALUES (?, ?, ?, ?, ?, ?)',
        'idsiis',
        [$userId, (float)$amount, $date, $categoryId, $walletId, $note]
    )->close();

    json_response(201, ['message' => 'Transaksi berhasil dibuat']);
}

function getAllTransactions(mysqli $conn, int $userId): void
{
    $transactions = getTransactionRows(
        $conn,
        'SELECT id, note, amount, transactions_date, category_id, wallet_id
         FROM transactions
         WHERE user_id = ?
         ORDER BY transactions_date DESC',
        'i',
        [$userId]
    );

    json_response(200, ['transactions' => $transactions]);
}

function getTransactionByDate(mysqli $conn, int $userId, string $date): void
{
    $transactions = getTransactionRows(
        $conn,
        'SELECT id, note, amount, transactions_date FROM transactions WHERE user_id = ? AND transactions_date = ? ORDER BY transactions_date DESC',
        'is', [$userId, $date]
    );
    json_response(200, ['transactions' => $transactions]);
}

function getTransactionByType(mysqli $conn, int $userId, string $type): void
{
    $transactions = getTransactionRows(
        $conn,
        'SELECT id, note, amount, transactions_date FROM transactions WHERE user_id = ? AND type = ? ORDER BY transactions_date DESC',
        'is', [$userId, $type]
    );
    json_response(200, ['transactions' => $transactions]);
}

function getTransactionByCategory(mysqli $conn, int $userId, int $categoryId): void
{
    $transactions = getTransactionRows(
            $conn,
        'SELECT id, note, amount, transactions_date FROM transactions WHERE user_id = ? AND category_id = ? ORDER BY transactions_date DESC',
        'ii', [$userId, $categoryId]
    );
    json_response(200, ['transactions' => $transactions]);
}

function getTransactionByWallet(mysqli $conn, int $userId, int $walletId): void
{
    $transactions = getTransactionRows(
        $conn,
        'SELECT id, description, amount, date FROM transactions WHERE user_id = ? AND wallet_id = ? ORDER BY date DESC',
        'ii', [$userId, $walletId]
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

function updateTransaction(mysqli $conn): void
{
    $userId = require_auth($conn);

    $in = get_json_body();
    $transactionId = filter_var($in['id'] ?? null, FILTER_VALIDATE_INT);
    $amount = $in['amount'] ?? null;
    $date = $in['transactions_date'] ?? null;
    $categoryId = filter_var($in['category_id'] ?? null, FILTER_VALIDATE_INT);
    $walletId = filter_var($in['wallet_id'] ?? null, FILTER_VALIDATE_INT);
    $note = $in['note'] ?? null;

    if (
        $transactionId === false || $transactionId === null ||
        !is_numeric($amount) || (float)$amount <= 0 ||
        !is_string($date) ||
        $categoryId === false || $categoryId === null ||
        $walletId === false || $walletId === null ||
        !is_string($note) || trim($note) === ''
    ) {
        json_response(422, ['error' => 'ID, jumlah, tanggal, kategori, wallet, dan catatan harus valid']);
    }

    db_run($conn,
        'UPDATE transactions SET amount = ?, transactions_date = ?, category_id = ?, wallet_id = ?, note = ? WHERE id = ? AND user_id = ?',
        'dsiisii', [$amount, $date, $categoryId, $walletId, $note, $transactionId, $userId]
    )->close();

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


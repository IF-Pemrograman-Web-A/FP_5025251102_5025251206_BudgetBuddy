<?php

require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/jwt.php';

$userId = require_auth($conn);

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST' && ($_POST['_method'] ?? '') === 'PUT') {
    $method = 'PUT';
}

const TRANSACTION_SELECT_SQL = 'SELECT
        t.id,
        t.note,
        t.amount,
        t.transactions_date,
        t.category_id,
        t.wallet_id,
        c.category,
        w.wallet,
        c.type,
        t.image_path
    FROM transactions t
    JOIN category c ON c.id = t.category_id AND c.user_id = t.user_id
    JOIN wallet w ON w.id = t.wallet_id AND w.user_id = t.user_id';

switch ($method) {
    case 'GET':
        if (isset($_GET['latest'])) {
            $limit = filter_var($_GET['latest'], FILTER_VALIDATE_INT);
            if ($limit === false || $limit === null || $limit <= 0) {
                json_response(422, ['error' => 'Limit harus berupa angka lebih dari 0.']);
            }
            getLatestTransactions($conn, $userId, $limit);
        } elseif (isset($_GET['start_date'], $_GET['end_date'])) {
            $startDate = (string) $_GET['start_date'];
            $endDate = (string) $_GET['end_date'];

            if (!isValidDate($startDate) || !isValidDate($endDate) || $startDate > $endDate) {
                json_response(422, ['error' => 'Rentang tanggal tidak valid.']);
            }

            getTransactionByDate($conn, $userId, $startDate, $endDate);
        } elseif (isset($_GET['type'])) {
            $type = (string) $_GET['type'];
            if (!in_array($type, ['income', 'expense'], true)) {
                json_response(422, ['error' => 'Tipe transaksi harus income atau expense.']);
            }
            getTransactionByType($conn, $userId, $type);
        } elseif (isset($_GET['category'])) {
            $categoryId = filter_var($_GET['category'], FILTER_VALIDATE_INT);
            if ($categoryId === false || $categoryId === null || $categoryId <= 0) {
                json_response(422, ['error' => 'ID kategori tidak valid.']);
            }
            getTransactionByCategory($conn, $userId, $categoryId);
        } elseif (isset($_GET['wallet'])) {
            $walletId = filter_var($_GET['wallet'], FILTER_VALIDATE_INT);
            if ($walletId === false || $walletId === null || $walletId <= 0) {
                json_response(422, ['error' => 'ID wallet tidak valid.']);
            }
            getTransactionByWallet($conn, $userId, $walletId);
        } else {
            getAllTransactions($conn, $userId);
        }
        break;
    case 'POST':
        createTransaction($conn, $userId);
        break;
    case 'PUT':
        updateTransaction($conn, $userId);
        break;
    case 'DELETE':
        deleteTransaction($conn, $userId);
        break;
    default:
        header('Allow: GET, POST, PUT, DELETE');
        json_response(405, ['error' => 'Method tidak diizinkan.']);
}

function isValidDate(string $date): bool
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return false;
    }

    [$year, $month, $day] = array_map('intval', explode('-', $date));
    return checkdate($month, $day, $year);
}

function getCategoryTypeForUser(mysqli $conn, int $userId, int $categoryId): ?string
{
    $stmt = db_run(
        $conn,
        'SELECT type FROM category WHERE id = ? AND user_id = ?',
        'ii',
        [$categoryId, $userId]
    );
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return $row['type'] ?? null;
}

function walletExistsForUser(mysqli $conn, int $userId, int $walletId): bool
{
    $stmt = db_run(
        $conn,
        'SELECT id FROM wallet WHERE id = ? AND user_id = ?',
        'ii',
        [$walletId, $userId]
    );
    $exists = (bool) $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return $exists;
}

function getSignedDelta(string $type, float $amount): float
{
    return $type === 'income' ? $amount : -$amount;
}

function adjustWalletBalance(mysqli $conn, int $userId, int $walletId, float $delta): void
{
    db_run(
        $conn,
        'UPDATE wallet SET balance = balance + ? WHERE id = ? AND user_id = ?',
        'dii',
        [round($delta, 2), $walletId, $userId]
    )->close();
}

function createTransaction(mysqli $conn, int $userId): void
{
    $in = $_POST ?: get_json_body();

    $note = trim((string) ($in['note'] ?? ''));
    $amount = $in['amount'] ?? null;
    $date = (string) ($in['transactions_date'] ?? '');
    $categoryId = filter_var($in['category_id'] ?? null, FILTER_VALIDATE_INT);
    $walletId = filter_var($in['wallet_id'] ?? null, FILTER_VALIDATE_INT);

    if (
        !is_numeric($amount) || (float) $amount <= 0 ||
        !isValidDate($date) ||
        $categoryId === false || $categoryId === null || $categoryId <= 0 ||
        $walletId === false || $walletId === null || $walletId <= 0 ||
        $note === ''
    ) {
        json_response(422, ['error' => 'Jumlah, tanggal (YYYY-MM-DD), kategori, wallet, dan catatan wajib diisi.']);
    }

    $categoryType = getCategoryTypeForUser($conn, $userId, $categoryId);
    if ($categoryType === null || !in_array($categoryType, ['income', 'expense'], true)) {
        json_response(422, ['error' => 'Kategori tidak ditemukan.']);
    }

    if (!walletExistsForUser($conn, $userId, $walletId)) {
        json_response(422, ['error' => 'Wallet tidak ditemukan.']);
    }

    $imagePath = saveTransactionImage();
    $amountFloat = (float) $amount;
    $delta = getSignedDelta($categoryType, $amountFloat);
    $newId = 0;

    $conn->begin_transaction();
    try {
        $stmt = db_run(
            $conn,
            'INSERT INTO transactions
                (user_id, amount, transactions_date, category_id, wallet_id, note, image_path)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            'idsiiss',
            [$userId, $amountFloat, $date, $categoryId, $walletId, $note, $imagePath]
        );
        $newId = (int) ($stmt->insert_id ?: $conn->insert_id);
        $stmt->close();

        adjustWalletBalance($conn, $userId, $walletId, $delta);
        $conn->commit();
    } catch (Throwable $e) {
        $conn->rollback();
        error_log('createTransaction error: ' . $e->getMessage());
        json_response(500, ['error' => 'Gagal menyimpan transaksi.']);
        return;
    }

    json_response(201, [
        'message' => 'Transaksi berhasil dibuat',
        'id' => $newId,
        'image_path' => $imagePath,
    ]);
}

function getAllTransactions(mysqli $conn, int $userId): void
{
    $transactions = getTransactionRows(
        $conn,
        TRANSACTION_SELECT_SQL . '
         WHERE t.user_id = ?
         ORDER BY t.transactions_date DESC, t.id DESC',
        'i',
        [$userId]
    );

    json_response(200, ['transactions' => $transactions]);
}

function getTransactionByDate(mysqli $conn, int $userId, string $startDate, string $endDate): void
{
    $transactions = getTransactionRows(
        $conn,
        TRANSACTION_SELECT_SQL . '
         WHERE t.user_id = ? AND t.transactions_date BETWEEN ? AND ?
         ORDER BY t.transactions_date DESC, t.id DESC',
        'iss',
        [$userId, $startDate, $endDate]
    );

    json_response(200, ['transactions' => $transactions]);
}

function getTransactionByType(mysqli $conn, int $userId, string $type): void
{
    $transactions = getTransactionRows(
        $conn,
        TRANSACTION_SELECT_SQL . '
         WHERE t.user_id = ? AND c.type = ?
         ORDER BY t.transactions_date DESC, t.id DESC',
        'is',
        [$userId, $type]
    );

    json_response(200, ['transactions' => $transactions]);
}

function getTransactionByCategory(mysqli $conn, int $userId, int $category): void
{
    $transactions = getTransactionRows(
        $conn,
        TRANSACTION_SELECT_SQL . '
         WHERE t.user_id = ? AND t.category_id = ?
         ORDER BY t.transactions_date DESC, t.id DESC',
        'ii',
        [$userId, $category]
    );

    json_response(200, ['transactions' => $transactions]);
}

function getTransactionByWallet(mysqli $conn, int $userId, int $wallet): void
{
    $transactions = getTransactionRows(
        $conn,
        TRANSACTION_SELECT_SQL . '
         WHERE t.user_id = ? AND t.wallet_id = ?
         ORDER BY t.transactions_date DESC, t.id DESC',
        'ii',
        [$userId, $wallet]
    );

    json_response(200, ['transactions' => $transactions]);
}

function getLatestTransactions(mysqli $conn, int $userId, int $limit): void
{
    $transactions = getTransactionRows(
        $conn,
        TRANSACTION_SELECT_SQL . '
         WHERE t.user_id = ?
         ORDER BY t.transactions_date DESC, t.id DESC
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
    $date = (string) ($in['transactions_date'] ?? '');
    $categoryId = filter_var($in['category_id'] ?? null, FILTER_VALIDATE_INT);
    $walletId = filter_var($in['wallet_id'] ?? null, FILTER_VALIDATE_INT);
    $note = trim((string) ($in['note'] ?? ''));

    if (
        $transactionId === false || $transactionId === null || $transactionId <= 0 ||
        !is_numeric($amount) || (float) $amount <= 0 ||
        !isValidDate($date) ||
        $categoryId === false || $categoryId === null || $categoryId <= 0 ||
        $walletId === false || $walletId === null || $walletId <= 0 ||
        $note === ''
    ) {
        json_response(422, ['error' => 'Data transaksi tidak valid.']);
    }

    $newType = getCategoryTypeForUser($conn, $userId, $categoryId);
    if ($newType === null || !in_array($newType, ['income', 'expense'], true)) {
        json_response(422, ['error' => 'Kategori tidak ditemukan.']);
    }

    if (!walletExistsForUser($conn, $userId, $walletId)) {
        json_response(422, ['error' => 'Wallet tidak ditemukan.']);
    }

    $checkStmt = db_run(
        $conn,
        'SELECT id FROM transactions WHERE id = ? AND user_id = ?',
        'ii',
        [$transactionId, $userId]
    );
    $exists = (bool) $checkStmt->get_result()->fetch_assoc();
    $checkStmt->close();

    if (!$exists) {
        json_response(404, ['error' => 'Transaksi tidak ditemukan.']);
    }

    $imagePath = saveTransactionImage();
    $newAmount = (float) $amount;
    $newDelta = getSignedDelta($newType, $newAmount);

    $conn->begin_transaction();
    try {
        $oldStmt = db_run(
            $conn,
            'SELECT t.amount, t.wallet_id, c.type
             FROM transactions t
             JOIN category c ON c.id = t.category_id AND c.user_id = t.user_id
             WHERE t.id = ? AND t.user_id = ?
             FOR UPDATE',
            'ii',
            [$transactionId, $userId]
        );
        $old = $oldStmt->get_result()->fetch_assoc();
        $oldStmt->close();

        if (!$old) {
            $conn->rollback();
            json_response(404, ['error' => 'Transaksi tidak ditemukan.']);
            return;
        }

        $oldWalletId = (int) $old['wallet_id'];
        $oldDelta = getSignedDelta($old['type'], (float) $old['amount']);

        if ($imagePath !== null) {
            db_run(
                $conn,
                'UPDATE transactions
                 SET amount = ?, transactions_date = ?, category_id = ?, wallet_id = ?, note = ?, image_path = ?
                 WHERE id = ? AND user_id = ?',
                'dsiissii',
                [$newAmount, $date, $categoryId, $walletId, $note, $imagePath, $transactionId, $userId]
            )->close();
        } else {
            db_run(
                $conn,
                'UPDATE transactions
                 SET amount = ?, transactions_date = ?, category_id = ?, wallet_id = ?, note = ?
                 WHERE id = ? AND user_id = ?',
                'dsiisii',
                [$newAmount, $date, $categoryId, $walletId, $note, $transactionId, $userId]
            )->close();
        }

        if ($oldWalletId === $walletId) {
            $netDelta = round($newDelta - $oldDelta, 2);
            if ($netDelta != 0.0) {
                adjustWalletBalance($conn, $userId, $walletId, $netDelta);
            }
        } else {
            adjustWalletBalance($conn, $userId, $oldWalletId, -$oldDelta);
            adjustWalletBalance($conn, $userId, $walletId, $newDelta);
        }

        $conn->commit();
    } catch (Throwable $e) {
        $conn->rollback();
        error_log('updateTransaction error: ' . $e->getMessage());
        json_response(500, ['error' => 'Gagal memperbarui transaksi.']);
        return;
    }

    json_response(200, ['message' => 'Transaksi berhasil diperbarui']);
}

function deleteTransaction(mysqli $conn, int $userId): void
{
    $in = get_json_body();
    $transactionId = filter_var($in['id'] ?? null, FILTER_VALIDATE_INT);

    if ($transactionId === false || $transactionId === null || $transactionId <= 0) {
        json_response(422, ['error' => 'ID transaksi wajib diisi.']);
    }

    $conn->begin_transaction();
    try {
        $oldStmt = db_run(
            $conn,
            'SELECT t.amount, t.wallet_id, c.type
             FROM transactions t
             JOIN category c ON c.id = t.category_id AND c.user_id = t.user_id
             WHERE t.id = ? AND t.user_id = ?
             FOR UPDATE',
            'ii',
            [$transactionId, $userId]
        );
        $old = $oldStmt->get_result()->fetch_assoc();
        $oldStmt->close();

        if (!$old) {
            $conn->rollback();
            json_response(404, ['error' => 'Transaksi tidak ditemukan.']);
            return;
        }

        $oldDelta = getSignedDelta($old['type'], (float) $old['amount']);

        db_run(
            $conn,
            'DELETE FROM transactions WHERE id = ? AND user_id = ?',
            'ii',
            [$transactionId, $userId]
        )->close();

        adjustWalletBalance($conn, $userId, (int) $old['wallet_id'], -$oldDelta);
        $conn->commit();
    } catch (Throwable $e) {
        $conn->rollback();
        error_log('deleteTransaction error: ' . $e->getMessage());
        json_response(500, ['error' => 'Gagal menghapus transaksi.']);
        return;
    }

    json_response(200, ['message' => 'Transaksi berhasil dihapus']);
}
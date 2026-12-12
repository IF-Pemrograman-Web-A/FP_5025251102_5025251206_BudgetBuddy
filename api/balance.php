<?php 

require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/jwt.php';

$userId = require_auth($conn);

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET': 
        if (isset($_GET['wallet'])) {
            getBalanceByWallet($conn, $userId, (int) $_GET['wallet']);
        } else if (isset($_GET['month'])) {
            getBalanceByMonth($conn, $userId, (int) $_GET['year'] ,(int) $_GET['month']);
        } else {
            getBalanceTotal($conn, $userId);
        }
        break;
    default:
        header('Allow: GET');
        json_response(405, ['error' => 'Method tidak diizinkan']);
}

function getBalanceTotal(mysqli $conn, int $userId): void
{
    $stmt = db_run($conn, 
        'SELECT COALESCE(SUM(CASE WHEN type = \'income\' THEN amount ELSE -amount END), 0) AS total_balance
        FROM v_transactions
        WHERE user_id = ?', 'i', [$userId]);

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $totalBalance = (float) ($row['total_balance'] ?? 0);

    $stmt->close();
    json_response(200, ['total_balance' => $totalBalance]);
}

function getBalanceByWallet(mysqli $conn, int $userId, int $walletId): void
{
    $stmt = db_run($conn, 
        'SELECT COALESCE(SUM(CASE WHEN type = \'income\' THEN amount ELSE -amount END),0) AS total_balance
        FROM v_transactions
        WHERE user_id = ? AND wallet_id = ?',
        'ii', 
        [$userId, $walletId]);

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $totalBalance = (float) ($row['total_balance'] ?? 0);

    $stmt->close();
    json_response(200, ['total_balance' => $totalBalance]);
}

function getBalanceByMonth(mysqli $conn, int $userId, int $year, int $month): void
{
    $stmt = db_run($conn, 
        'SELECT COALESCE(SUM(CASE WHEN type = \'income\' THEN amount ELSE -amount END), 0) AS total_balance
        FROM v_transactions
        WHERE user_id = ? AND YEAR(transactions_date) = ? AND MONTH(transactions_date) = ?',
        'iii', 
        [$userId, $year, $month]);

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $totalBalance = (float) ($row['total_balance'] ?? 0);

    $stmt->close();
    json_response(200, ['total_balance' => $totalBalance]);
}
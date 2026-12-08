<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/balance-functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['message' => 'Method not allowed']);
    exit;
}

echo json_encode([
    'total_balance' => getTotalBalance($conn)
]);

?>
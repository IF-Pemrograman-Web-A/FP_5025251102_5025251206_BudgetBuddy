<?php 

function getRecentTransactions($conn, $limit = 5) {
    $sql = "SELECT * FROM transactions ORDER BY transactions_date DESC LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function createTransactions($conn, $user_id, $amount, $description) {
    $sql = "INSERT INTO transactions (user_id, amount, description, transactions_date) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ids", $user_id, $amount, $description);
    return $stmt->execute();
}

?>
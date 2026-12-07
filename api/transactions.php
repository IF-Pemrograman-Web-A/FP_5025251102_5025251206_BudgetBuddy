<?php 
function getRecentTransactions($conn, $limit = 5) {
    $sql = "SELECT * FROM transactions ORDER BY transactions_date DESC LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function createTransactions($conn, $user_id, $amount, $note, $category_id, $wallet_id) {
    $sql = "INSERT INTO transactions (user_id, amount, transactions_date, category_id, wallet_id, note, created_at) VALUES (?, ?, CURDATE(), ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("idiis", $user_id, $amount, $category_id, $wallet_id, $note);
    return $stmt->execute();
}
// id	user_id	amount	transactions_date	category_id	wallet_id	note	created_at	

?>
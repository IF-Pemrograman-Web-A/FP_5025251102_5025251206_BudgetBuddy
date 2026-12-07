<?php 

use Ramsey\Uuid\Uuid;
function create_user($conn, $username, $email, $password) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $id = Uuid::uuid7()->toString();
    $sql = "INSERT INTO users (id, username, email, password_hash, created_at) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $id, $username, $email, $hashedPassword, date('Y-m-d H:i:s'));
    return $stmt->execute();
}

function get_user_by_email($conn, $email) {
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

?>
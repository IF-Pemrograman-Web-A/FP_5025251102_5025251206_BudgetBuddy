<?php

function getTotalBalance($conn) {
    $sql = "SELECT SUM(amount) as total FROM transactions";
    $result = $conn->query($sql);
    if ($result && $row = $result->fetch_assoc()) {
        return $row['total'] ?? 0;
    }
    return 0;
}

?>
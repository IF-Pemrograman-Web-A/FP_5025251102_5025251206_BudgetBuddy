<?php

function getTotalBalance(mysqli $conn): float
{
    $sql = "SELECT COALESCE(SUM(amount), 0) AS total FROM transactions";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    return (float) $row['total'];
}

?>
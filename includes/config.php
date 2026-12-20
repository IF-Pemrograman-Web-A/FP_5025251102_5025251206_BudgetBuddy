<?php

require_once dirname(__DIR__) . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

$servername = $_ENV['DB_HOST'] ?? getenv('DB_HOST');
$username   = $_ENV['DB_USERNAME'] ?? getenv('DB_USERNAME');
$password   = $_ENV['DB_PASSWORD'] ?? getenv('DB_PASSWORD');
$database   = $_ENV['DB_NAME'] ?? getenv('DB_NAME');
$port       = (int) ($_ENV['DB_PORT'] ?? getenv('DB_PORT') ?: 3306);

if (!$servername || !$username || !$database) {
    die("Database configuration is incomplete.");
}

$conn = new mysqli(
    $servername,
    $username,
    $password ?: '',
    $database,
    $port
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
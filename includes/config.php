<?php 
require_once dirname(__DIR__) . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

if(!empty($_ENV['DATABASE_URL'])) {
    $dbUrl = $_ENV['DATABASE_URL'];

    $servername = $dbUrl['DB_HOST'];
    $username = $dbUrl['DB_USERNAME'];
    $password = $dbUrl['DB_PASSWORD'];
    $database = $dbUrl['DB_NAME'];
    $port = $dbUrl['port'] ?? 3306;
}else {
    $servername = $_ENV['DB_HOST'];
    $username = $_ENV['DB_USERNAME'];
    $password = $_ENV['DB_PASSWORD'];
    $database = $_ENV['DB_NAME'];
    $port = 3306;
}

$conn = new mysqli($servername, $username, $password, $database);
$conn->set_charset('utf8mb4');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
<?php
$host = getenv('DB_HOST');
$port = getenv('DB_PORT');
$database = getenv('DB_NAME');
$username = getenv('DB_USER');
$password = getenv('DB_PASSWORD');

$host = $host === false || $host === '' ? 'localhost' : $host;
$port = $port === false || $port === '' ? '3306' : $port;
$database = $database === false || $database === '' ? 'golden_aura_db' : $database;
$username = $username === false ? 'root' : $username;
$password = $password === false ? '' : $password;
$dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
$dbError = null;
$pdo = null;

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    $dbError = "Database connection is unavailable. Configure DB_HOST, DB_PORT, DB_NAME, DB_USER, and DB_PASSWORD.";
}
?>

<?php
$dsn = "mysql:host=localhost;dbname=golden_aura_db;charset=utf8mb4";
$dbError = null;
$pdo = null;

try {
    $pdo = new PDO($dsn, "root", "", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    $dbError = "Database connection is unavailable. Please start MySQL in XAMPP and refresh the page.";
}
?>

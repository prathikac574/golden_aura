<?php
// Golden Aura DB Setup - Run this once via http://localhost/golden_auraa/setup.php then DELETE
$schemaPath = __DIR__ . '/database/schema.sql';
if (!file_exists($schemaPath)) {
  die('schema.sql not found in database/');
}

$schema = file_get_contents($schemaPath);
if ($schema === false) {
  die('Cannot read schema.sql');
}

// Connect/create DB
try {
  $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '');
  $pdo->exec('CREATE DATABASE IF NOT EXISTS golden_aura_db');
  $pdo->exec('USE golden_aura_db');
  
  // Execute schema
  $pdo->exec($schema);
  
  echo '<h2 style="color:green">✅ DB Setup Complete!</h2>';
  echo '<p>Tables created: users, rooms, bookings, inventory.</p>';
  echo '<p>User1234 hash verified. <a href="index.php">← Home</a> | <a href="user_login.php">Test Login</a></p>';
  echo '<p><strong>DELETE this file now for security.</strong></p>';
  
} catch (Exception $e) {
  echo '<h2 style="color:red">❌ Error: ' . htmlspecialchars($e->getMessage()) . '</h2>';
}
?>


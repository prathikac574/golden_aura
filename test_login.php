<?php
require 'includes/db.php';
require 'includes/functions.php';

$testUser = 'user1234';
$testPass = 'user1234';

$stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
$stmt->execute([$testUser]);
$user = $stmt->fetch();

if ($user) {
  echo "<h2>User Found: " . htmlspecialchars($user['username']) . "</h2>";
  echo "Hash: " . htmlspecialchars($user['password_hash']) . "<br>";
  echo "Password Verify ('user1234'): " . (password_verify($testPass, $user['password_hash']) ? '✅ SUCCESS' : '❌ FAIL') . "<br>";
} else {
  echo "User not found";
}

echo '<br><a href="user_login.php">← Login</a>';
?>


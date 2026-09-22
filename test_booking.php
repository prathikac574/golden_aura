<?php
require 'includes/db.php';
require 'includes/functions.php';

echo "Current User: " . json_encode(currentUser()) . "\n";
if ($pdo) {
  $stmt = $pdo->query("SELECT * FROM bookings ORDER BY id DESC LIMIT 5");
  echo "Recent Bookings: " . json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} else {
  echo "No PDO";
}
?>


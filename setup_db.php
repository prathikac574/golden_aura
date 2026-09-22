<?php
// Database connection to create database
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    
    // Read and execute SQL file
    $sql = file_get_contents('setup.sql');
    
    // Split by semicolon and execute each statement
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            $pdo->exec($statement);
        }
    }
    
    echo "<h2 style='color: green;'>✓ Database Created Successfully!</h2>";
    echo "<p>Tables created: rooms, room_inventory, bookings</p>";
    echo "<p><a href='index.php'>Go to Home Page</a></p>";
    
} catch (PDOException $e) {
    echo "<h2 style='color: red;'>✗ Error: " . $e->getMessage() . "</h2>";
}
?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    $sessionPath = __DIR__ . '/../.sessions';
    if (!is_dir($sessionPath)) {
        mkdir($sessionPath, 0777, true);
    }
    session_save_path($sessionPath);
    session_start();
}

function bookingRef() {
    return 'GA-' . date('Ymd') . '-' . rand(1000, 9999);
}

function currentUser() {
    return $_SESSION['user'] ?? null;
}

function isLoggedIn() {
    return currentUser() !== null;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: user_login.php');
        exit;
    }
}

function loginUser(array $user) {
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'username' => $user['username'],
        'full_name' => $user['full_name'],
        'email' => $user['email'],
    ];
}

function logoutUser() {
    unset($_SESSION['user']);
}

function selectedStayDate($value) {
    $date = DateTime::createFromFormat('Y-m-d', (string) $value);
    if (!$date || $date->format('Y-m-d') !== $value) {
        return date('Y-m-d');
    }

    return $value;
}

function dbIsAvailable($pdo) {
    return $pdo instanceof PDO;
}
?>

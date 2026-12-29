<?php
require_once __DIR__ . '/db.php';

class MysqlSessionHandler implements SessionHandlerInterface {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function open($path, $name): bool {
        return true;
    }

    public function close(): bool {
        return true;
    }

    public function read($id): string {
        $statement = $this->pdo->prepare('SELECT session_data FROM sessions WHERE id = ?');
        $statement->execute([$id]);
        $data = $statement->fetchColumn();

        return $data === false ? '' : (string) $data;
    }

    public function write($id, $data): bool {
        $statement = $this->pdo->prepare(
            'INSERT INTO sessions (id, session_data, last_activity) VALUES (?, ?, ?) ' .
            'ON DUPLICATE KEY UPDATE session_data = VALUES(session_data), last_activity = VALUES(last_activity)'
        );

        return $statement->execute([$id, $data, time()]);
    }

    public function destroy($id): bool {
        $statement = $this->pdo->prepare('DELETE FROM sessions WHERE id = ?');

        return $statement->execute([$id]);
    }

    public function gc($maxLifetime): int {
        $statement = $this->pdo->prepare('DELETE FROM sessions WHERE last_activity < ?');
        $statement->execute([time() - (int) $maxLifetime]);

        return $statement->rowCount();
    }
}

if (session_status() === PHP_SESSION_NONE) {
    $sessionDriver = getenv('SESSION_DRIVER');
    if ($sessionDriver === false || $sessionDriver === '') {
        $sessionDriver = getenv('VERCEL') ? 'mysql' : 'files';
    }

    if (!in_array($sessionDriver, ['files', 'mysql'], true)) {
        throw new RuntimeException('SESSION_DRIVER must be either "files" or "mysql".');
    }

    if ($sessionDriver === 'mysql') {
        if (dbIsAvailable($pdo)) {
            session_set_save_handler(new MysqlSessionHandler($pdo), true);
            session_start();
        } else {
            error_log('SESSION_DRIVER=mysql requires a working MySQL connection; session startup was skipped.');
        }
    } else {
        $sessionPath = __DIR__ . '/../.sessions';
        if (!is_dir($sessionPath) && !mkdir($sessionPath, 0700, true) && !is_dir($sessionPath)) {
            throw new RuntimeException('Unable to create the PHP session directory.');
        }

        if (!is_writable($sessionPath)) {
            throw new RuntimeException('The PHP session directory is not writable.');
        }

        if (session_save_path($sessionPath) === false) {
            throw new RuntimeException('Unable to configure the PHP session directory.');
        }

        session_start();
    }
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

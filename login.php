<?php
$host = 'localhost';
$dbname = 'company_wide';
$dbUser = 'company_user';
$dbPass = 'company_pass';

function wantsJson(): bool {
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    return str_contains($accept, 'application/json');
}

function respondError(int $status, string $message): void {
    http_response_code($status);
    if (wantsJson()) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => false, 'error' => $message]);
        exit;
    }
    echo '<h2>Login Error</h2><p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p><p><a href="index.html">Go back</a></p>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$usernameOrEmail = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($usernameOrEmail === '' || $password === '') {
    respondError(400, 'Username/email and password are required.');
}

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $dbUser,
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Ensure users table exists so login doesn't crash before first registration
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            email VARCHAR(255) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )"
    );

    $stmt = $pdo->prepare(
        'SELECT id, username, password_hash FROM users WHERE username = :username OR email = :email LIMIT 1'
    );
    $stmt->execute([
        ':username' => $usernameOrEmail,
        ':email' => $usernameOrEmail,
    ]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password_hash'])) {
        respondError(401, 'Invalid username/email or password.');
    }

    if (wantsJson()) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => true, 'redirect' => 'home.html']);
        exit;
    }

    header('Location: home.html');
    exit;
} catch (PDOException $e) {
    respondError(500, 'Database error: ' . $e->getMessage());
}

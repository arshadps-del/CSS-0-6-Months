<?php
// Database configuration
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
    echo '<h2>Registration Error</h2><p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p><p><a href="register.html">Go back</a></p>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.html');
    exit;
}

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

$errors = [];

if ($username === '') {
    $errors[] = 'Username is required.';
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email address is required.';
}

if ($password === '') {
    $errors[] = 'Password is required.';
}

if ($password !== $confirmPassword) {
    $errors[] = 'Passwords do not match.';
}

if (!empty($errors)) {
    respondError(400, implode(' ', $errors));
}

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $dbUser,
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Ensure users table exists
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            email VARCHAR(255) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )"
    );

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        'INSERT INTO users (username, email, password_hash) VALUES (:username, :email, :password_hash)'
    );
    $stmt->execute([
        ':username' => $username,
        ':email' => $email,
        ':password_hash' => $passwordHash,
    ]);

    if (wantsJson()) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => true, 'redirect' => 'home.html']);
        exit;
    }

    header('Location: home.html');
    exit;
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        respondError(409, 'That username or email is already registered.');
    }

    respondError(500, 'Could not register user: ' . $e->getMessage());
}

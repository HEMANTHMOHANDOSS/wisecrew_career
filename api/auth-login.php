<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$users = [
    ['id' => 1, 'email' => 'test@example.com', 'password' => 'password123', 'name' => 'Test User'],
    ['id' => 2, 'email' => 'john@example.com', 'password' => 'password123', 'name' => 'John Doe'],
];

$user = null;
foreach ($users as $u) {
    if ($u['email'] === $email && $u['password'] === $password) {
        $user = $u;
        break;
    }
}

if ($user) {
    $_SESSION['user'] = $user;
    echo json_encode(['success' => true, 'message' => 'Login successful']);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
}

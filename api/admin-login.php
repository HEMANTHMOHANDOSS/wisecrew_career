<?php
require_once __DIR__ . '/../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_code = $_POST['admin_code'] ?? '';

    if ($admin_code === 'admin123') {
        $_SESSION['admin'] = true;
        header('Location: ' . BASE_URL . '/pages/admin.php');
    } else {
        $_SESSION['error'] = 'Invalid admin code';
        header('Location: ' . BASE_URL . '/pages/admin.php');
    }
} else {
    header('Location: ' . BASE_URL . '/pages/admin.php');
}
exit;

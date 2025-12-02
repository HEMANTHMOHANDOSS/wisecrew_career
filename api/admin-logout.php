<?php
require_once __DIR__ . '/../config/config.php';

unset($_SESSION['admin']);
header('Location: ' . BASE_URL . '/pages/admin.php');
exit;

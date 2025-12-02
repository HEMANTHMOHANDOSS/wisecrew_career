<?php
define('BASE_URL', 'http://localhost:8000');
define('APP_NAME', 'WiseCrew Careers');
define('APP_VERSION', '1.0.0');

session_start();

$_SESSION['theme'] = $_SESSION['theme'] ?? 'light';
$_SESSION['user'] = $_SESSION['user'] ?? null;

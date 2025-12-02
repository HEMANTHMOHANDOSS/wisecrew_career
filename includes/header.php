<?php
require_once __DIR__ . '/../config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - Careers</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.2/dist/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.555.0/umd/lucide.min.js"></script>
</head>
<body class="<?php echo $_SESSION['theme']; ?>">
    <nav class="glass-nav">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <i class="fas fa-briefcase text-2xl text-blue-500"></i>
                <span class="text-xl font-bold">WiseCrew</span>
            </div>
            <ul class="nav-links flex space-x-8">
                <li><a href="<?php echo BASE_URL; ?>/index.php" class="nav-link">Home</a></li>
                <li><a href="<?php echo BASE_URL; ?>/pages/jobs.php" class="nav-link">Jobs</a></li>
                <li><a href="<?php echo BASE_URL; ?>/pages/internships.php" class="nav-link">Internships</a></li>
                <li><a href="<?php echo BASE_URL; ?>/pages/culture.php" class="nav-link">Culture</a></li>
                <?php if (isset($_SESSION['user'])): ?>
                    <li><a href="<?php echo BASE_URL; ?>/pages/candidate-dashboard.php" class="nav-link">Dashboard</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/api/logout.php" class="nav-link text-red-500">Logout</a></li>
                <?php else: ?>
                    <li><a href="<?php echo BASE_URL; ?>/pages/candidate-auth.php" class="nav-link">Apply Now</a></li>
                <?php endif; ?>
            </ul>
            <button id="theme-toggle" class="p-2 rounded-lg glass-button">
                <i class="fas fa-moon"></i>
            </button>
        </div>
    </nav>

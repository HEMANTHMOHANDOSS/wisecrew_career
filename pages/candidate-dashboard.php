<?php
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/pages/candidate-auth.php');
    exit;
}

$user = $_SESSION['user'];
?>

<main class="container mx-auto px-4 py-8">
    <div class="mb-8 fade-in">
        <h1 class="text-4xl font-bold mb-2">Welcome, <?php echo htmlspecialchars($user['name'] ?? $user['email']); ?>!</h1>
        <p class="text-xl opacity-90">Manage your applications and profile</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="glass-effect p-6 fade-in">
            <div class="text-3xl font-bold text-blue-500 mb-2">3</div>
            <p class="font-semibold">Applications</p>
        </div>
        <div class="glass-effect p-6 fade-in">
            <div class="text-3xl font-bold text-green-500 mb-2">1</div>
            <p class="font-semibold">Under Review</p>
        </div>
        <div class="glass-effect p-6 fade-in">
            <div class="text-3xl font-bold text-yellow-500 mb-2">2</div>
            <p class="font-semibold">Interviews</p>
        </div>
        <div class="glass-effect p-6 fade-in">
            <div class="text-3xl font-bold text-purple-500 mb-2">0</div>
            <p class="font-semibold">Offers</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <div class="glass-effect p-8 mb-8 fade-in">
                <h2 class="text-2xl font-bold mb-6">Your Applications</h2>
                <div class="space-y-4">
                    <div class="border-l-4 border-blue-500 pl-4 py-4">
                        <h3 class="font-semibold">Senior Full Stack Developer</h3>
                        <p class="text-sm opacity-75">WiseCrew • Applied 3 days ago</p>
                        <span class="badge mt-2">Under Review</span>
                    </div>
                    <div class="border-l-4 border-yellow-500 pl-4 py-4">
                        <h3 class="font-semibold">Product Designer</h3>
                        <p class="text-sm opacity-75">WiseCrew • Applied 1 week ago</p>
                        <span class="badge warning">Interview Scheduled</span>
                    </div>
                    <div class="border-l-4 border-green-500 pl-4 py-4">
                        <h3 class="font-semibold">Software Development Internship</h3>
                        <p class="text-sm opacity-75">WiseCrew • Applied 2 weeks ago</p>
                        <span class="badge success">Accepted</span>
                    </div>
                </div>
            </div>

            <div class="glass-effect p-8 fade-in">
                <h2 class="text-2xl font-bold mb-6">Next Interview</h2>
                <div class="border-b border-white/20 pb-6 mb-6">
                    <h3 class="font-semibold text-lg mb-2">Product Designer - Interview Round 1</h3>
                    <p class="opacity-75 mb-4">WiseCrew</p>
                    <div class="flex gap-6 flex-wrap">
                        <div>
                            <p class="text-sm opacity-75">Date & Time</p>
                            <p class="font-semibold">Dec 10, 2024 • 2:00 PM UTC</p>
                        </div>
                        <div>
                            <p class="text-sm opacity-75">Type</p>
                            <p class="font-semibold">Video Call</p>
                        </div>
                    </div>
                </div>
                <button class="glass-button primary">Join Interview</button>
            </div>
        </div>

        <div class="fade-in">
            <div class="glass-effect p-8 sticky top-24 mb-8">
                <h2 class="text-xl font-bold mb-6">Profile</h2>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm opacity-75">Email</p>
                        <p class="font-semibold"><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    <div>
                        <p class="text-sm opacity-75">Name</p>
                        <p class="font-semibold"><?php echo htmlspecialchars($user['name'] ?? 'N/A'); ?></p>
                    </div>
                </div>
            </div>

            <div class="glass-effect p-8 sticky top-96 fade-in">
                <h2 class="text-xl font-bold mb-6">Quick Actions</h2>
                <div class="space-y-3">
                    <a href="<?php echo BASE_URL; ?>/pages/jobs.php" class="glass-button primary block text-center py-2">Browse Jobs</a>
                    <a href="<?php echo BASE_URL; ?>/pages/internships.php" class="glass-button block text-center py-2">View Internships</a>
                    <button class="glass-button w-full py-2">Edit Profile</button>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

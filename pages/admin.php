<?php
require_once __DIR__ . '/../includes/header.php';

$admin_authenticated = $_SESSION['admin'] ?? false;

if (!$admin_authenticated) {
    ?>
    <main class="container mx-auto px-4 py-8">
        <div class="max-w-md mx-auto mt-12">
            <div class="glass-effect p-8 fade-in">
                <h1 class="text-3xl font-bold mb-8 text-center">Admin Portal</h1>

                <form method="POST" action="<?php echo BASE_URL; ?>/api/admin-login.php">
                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Admin Code</label>
                        <input type="password" name="admin_code" class="form-input" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="glass-button primary w-full py-3 font-semibold">Access Admin Portal</button>
                </form>
            </div>
        </div>
    </main>
    <?php
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}
?>

<main class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8 fade-in">
        <h1 class="text-4xl font-bold">Admin Dashboard</h1>
        <a href="<?php echo BASE_URL; ?>/api/admin-logout.php" class="glass-button">Logout</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="glass-effect p-6 fade-in">
            <div class="text-3xl font-bold text-blue-500 mb-2">6</div>
            <p class="font-semibold">Open Positions</p>
        </div>
        <div class="glass-effect p-6 fade-in">
            <div class="text-3xl font-bold text-green-500 mb-2">24</div>
            <p class="font-semibold">Total Applications</p>
        </div>
        <div class="glass-effect p-6 fade-in">
            <div class="text-3xl font-bold text-yellow-500 mb-2">8</div>
            <p class="font-semibold">In Review</p>
        </div>
        <div class="glass-effect p-6 fade-in">
            <div class="text-3xl font-bold text-purple-500 mb-2">3</div>
            <p class="font-semibold">Interview Stage</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <div class="glass-effect p-8 mb-8 fade-in">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Recent Applications</h2>
                    <a href="#" class="text-blue-500 hover:underline">View All</a>
                </div>

                <div class="space-y-4">
                    <div class="border-l-4 border-blue-500 pl-4 py-4 hover:bg-white/10 rounded px-4 transition cursor-pointer">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-semibold">John Doe</p>
                                <p class="text-sm opacity-75">Senior Full Stack Developer</p>
                            </div>
                            <span class="badge">Under Review</span>
                        </div>
                        <p class="text-sm opacity-75">Applied on Dec 5, 2024</p>
                    </div>

                    <div class="border-l-4 border-green-500 pl-4 py-4 hover:bg-white/10 rounded px-4 transition cursor-pointer">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-semibold">Jane Smith</p>
                                <p class="text-sm opacity-75">Product Designer</p>
                            </div>
                            <span class="badge success">Interview Scheduled</span>
                        </div>
                        <p class="text-sm opacity-75">Applied on Dec 3, 2024</p>
                    </div>

                    <div class="border-l-4 border-yellow-500 pl-4 py-4 hover:bg-white/10 rounded px-4 transition cursor-pointer">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-semibold">Mike Johnson</p>
                                <p class="text-sm opacity-75">Junior Backend Developer</p>
                            </div>
                            <span class="badge warning">Interview Round 2</span>
                        </div>
                        <p class="text-sm opacity-75">Applied on Nov 28, 2024</p>
                    </div>
                </div>
            </div>

            <div class="glass-effect p-8 fade-in">
                <h2 class="text-2xl font-bold mb-6">Manage Job Postings</h2>

                <div class="space-y-4">
                    <div class="border-b border-white/20 pb-4">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-semibold">Senior Full Stack Developer</h3>
                            <div class="space-x-2">
                                <button class="glass-button text-sm px-3 py-1">Edit</button>
                                <button class="glass-button text-sm px-3 py-1 text-red-500">Close</button>
                            </div>
                        </div>
                        <p class="text-sm opacity-75">Posted 15 days ago • 8 applications</p>
                    </div>

                    <div class="border-b border-white/20 pb-4">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-semibold">Product Designer</h3>
                            <div class="space-x-2">
                                <button class="glass-button text-sm px-3 py-1">Edit</button>
                                <button class="glass-button text-sm px-3 py-1 text-red-500">Close</button>
                            </div>
                        </div>
                        <p class="text-sm opacity-75">Posted 10 days ago • 5 applications</p>
                    </div>
                </div>

                <button class="glass-button primary mt-6 w-full py-3">+ Post New Job</button>
            </div>
        </div>

        <div class="fade-in">
            <div class="glass-effect p-8 sticky top-24 mb-8">
                <h2 class="text-xl font-bold mb-6">Quick Stats</h2>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between mb-2">
                            <span>Application Rate</span>
                            <span class="font-bold">+24%</span>
                        </div>
                        <div class="w-full bg-white/20 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: 24%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-2">
                            <span>Conversion Rate</span>
                            <span class="font-bold">12%</span>
                        </div>
                        <div class="w-full bg-white/20 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full" style="width: 12%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-2">
                            <span>Avg. Time to Fill</span>
                            <span class="font-bold">28 days</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="glass-effect p-8 sticky top-96 fade-in">
                <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
                <div class="space-y-3">
                    <button class="glass-button primary block text-center w-full py-2 text-sm">Post New Job</button>
                    <button class="glass-button block text-center w-full py-2 text-sm">View Applications</button>
                    <button class="glass-button block text-center w-full py-2 text-sm">Send Interviews</button>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

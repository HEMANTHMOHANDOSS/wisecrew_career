<?php require_once __DIR__ . '/../includes/header.php'; ?>

<main class="container mx-auto px-4 py-8">
    <div class="mb-8 fade-in">
        <h1 class="text-4xl font-bold mb-4">Internship Programs</h1>
        <p class="text-xl opacity-90">Launch your career with our comprehensive internship programs.</p>
    </div>

    <div class="card-grid">
        <div class="card fade-in cursor-pointer" onclick="window.location.href='<?php echo BASE_URL; ?>/pages/internship-detail.php?id=1'">
            <h3>Software Development Internship</h3>
            <p class="mb-4">Learn full-stack development working on real projects. 12-week program with mentorship.</p>
            <div class="flex justify-between items-center">
                <span class="badge">12 Weeks</span>
                <span class="badge success">Remote</span>
            </div>
        </div>

        <div class="card fade-in cursor-pointer" onclick="window.location.href='<?php echo BASE_URL; ?>/pages/internship-detail.php?id=2'">
            <h3>Product Design Internship</h3>
            <p class="mb-4">Collaborate with designers and build your portfolio. Work on real design projects.</p>
            <div class="flex justify-between items-center">
                <span class="badge">12 Weeks</span>
                <span class="badge success">Remote</span>
            </div>
        </div>

        <div class="card fade-in cursor-pointer" onclick="window.location.href='<?php echo BASE_URL; ?>/pages/internship-detail.php?id=3'">
            <h3>Data Science Internship</h3>
            <p class="mb-4">Analyze data and build ML models. Work with cutting-edge tools and technologies.</p>
            <div class="flex justify-between items-center">
                <span class="badge">12 Weeks</span>
                <span class="badge success">Remote</span>
            </div>
        </div>

        <div class="card fade-in cursor-pointer" onclick="window.location.href='<?php echo BASE_URL; ?>/pages/internship-detail.php?id=4'">
            <h3>Marketing Internship</h3>
            <p class="mb-4">Learn marketing strategies and campaigns. Contribute to real marketing initiatives.</p>
            <div class="flex justify-between items-center">
                <span class="badge">10 Weeks</span>
                <span class="badge success">Hybrid</span>
            </div>
        </div>

        <div class="card fade-in cursor-pointer" onclick="window.location.href='<?php echo BASE_URL; ?>/pages/internship-detail.php?id=5'">
            <h3>Business Operations Internship</h3>
            <p class="mb-4">Support business operations and learn about company management.</p>
            <div class="flex justify-between items-center">
                <span class="badge">12 Weeks</span>
                <span class="badge success">Hybrid</span>
            </div>
        </div>

        <div class="card fade-in cursor-pointer" onclick="window.location.href='<?php echo BASE_URL; ?>/pages/internship-detail.php?id=6'">
            <h3>UX Research Internship</h3>
            <p class="mb-4">Conduct user research and contribute to product insights.</p>
            <div class="flex justify-between items-center">
                <span class="badge">12 Weeks</span>
                <span class="badge success">Remote</span>
            </div>
        </div>
    </div>

    <section class="glass-effect p-12 mt-12 fade-in">
        <h2 class="text-2xl font-bold mb-6">Internship FAQ</h2>
        <div class="space-y-4">
            <details class="glass-effect p-4" open>
                <summary class="cursor-pointer font-semibold">What are the requirements?</summary>
                <p class="mt-3 opacity-90">Most of our internships require currently enrolled students or recent graduates. We welcome all majors!</p>
            </details>
            <details class="glass-effect p-4">
                <summary class="cursor-pointer font-semibold">Is housing provided?</summary>
                <p class="mt-3 opacity-90">Our remote internships don't require relocation. For on-site programs, we provide housing allowance.</p>
            </details>
            <details class="glass-effect p-4">
                <summary class="cursor-pointer font-semibold">What is the internship duration?</summary>
                <p class="mt-3 opacity-90">Most internships are 10-12 weeks. We also offer semester-long options.</p>
            </details>
            <details class="glass-effect p-4">
                <summary class="cursor-pointer font-semibold">Do interns get converted to full-time?</summary>
                <p class="mt-3 opacity-90">Yes! Many of our interns transition to full-time positions. Strong performance is rewarded with offers.</p>
            </details>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<main class="container mx-auto px-4 py-8">
    <section class="hero-section fade-in">
        <div class="max-w-4xl mx-auto">
            <h1>Join WiseCrew</h1>
            <p class="text-xl mt-6 opacity-90">Build your career with us. Apply now and unlock your potential.</p>
            <div class="flex gap-4 justify-center mt-12">
                <a href="<?php echo BASE_URL; ?>/pages/jobs.php" class="glass-button primary px-8 py-3 text-lg">Explore Jobs</a>
                <a href="<?php echo BASE_URL; ?>/pages/internships.php" class="glass-button px-8 py-3 text-lg">View Internships</a>
            </div>
        </div>
    </section>

    <section class="py-12">
        <h2 class="text-3xl font-bold mb-12 text-center">Why Join WiseCrew?</h2>
        <div class="card-grid">
            <div class="card fade-in">
                <div class="text-4xl mb-4"><i class="fas fa-rocket text-blue-500"></i></div>
                <h3>Growth Opportunities</h3>
                <p>Accelerate your career with mentorship from industry experts and real-world projects that matter.</p>
            </div>
            <div class="card fade-in">
                <div class="text-4xl mb-4"><i class="fas fa-users text-green-500"></i></div>
                <h3>Great Team Culture</h3>
                <p>Work with talented individuals in a collaborative environment that values innovation and creativity.</p>
            </div>
            <div class="card fade-in">
                <div class="text-4xl mb-4"><i class="fas fa-lightbulb text-yellow-500"></i></div>
                <h3>Innovation First</h3>
                <p>Be part of cutting-edge projects that are shaping the future of technology and business.</p>
            </div>
            <div class="card fade-in">
                <div class="text-4xl mb-4"><i class="fas fa-briefcase text-purple-500"></i></div>
                <h3>Competitive Benefits</h3>
                <p>Enjoy competitive salaries, flexible work arrangements, and comprehensive benefits package.</p>
            </div>
            <div class="card fade-in">
                <div class="text-4xl mb-4"><i class="fas fa-chart-line text-cyan-500"></i></div>
                <h3>Career Progression</h3>
                <p>Clear career paths and opportunities for advancement with transparent promotion criteria.</p>
            </div>
            <div class="card fade-in">
                <div class="text-4xl mb-4"><i class="fas fa-globe text-red-500"></i></div>
                <h3>Global Reach</h3>
                <p>Connect with professionals worldwide and gain exposure to diverse projects and perspectives.</p>
            </div>
        </div>
    </section>

    <section class="py-12">
        <h2 class="text-3xl font-bold mb-12 text-center">Latest Opportunities</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="glass-effect p-8 fade-in">
                <h3 class="text-2xl font-bold mb-4">Open Jobs</h3>
                <p class="mb-6 opacity-90">Explore our current job openings across various departments and experience levels.</p>
                <a href="<?php echo BASE_URL; ?>/pages/jobs.php" class="glass-button primary inline-block">View All Jobs →</a>
            </div>
            <div class="glass-effect p-8 fade-in">
                <h3 class="text-2xl font-bold mb-4">Internship Programs</h3>
                <p class="mb-6 opacity-90">Start your career with our comprehensive internship programs designed for growth.</p>
                <a href="<?php echo BASE_URL; ?>/pages/internships.php" class="glass-button primary inline-block">Learn More →</a>
            </div>
        </div>
    </section>

    <section class="glass-effect p-12 mb-12 fade-in">
        <h2 class="text-3xl font-bold mb-8 text-center">Application Process</h2>
        <div class="max-w-4xl mx-auto">
            <div class="step-indicator">
                <div class="step completed">
                    <div class="step-number"><i class="fas fa-check"></i></div>
                    <div class="step-label">Browse</div>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-label">Apply</div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-label">Interview</div>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <div class="step-label">Offer</div>
                </div>
            </div>
            <p class="text-center mt-8 opacity-90">Our streamlined process ensures you get feedback quickly. Most candidates hear back within 2 weeks.</p>
        </div>
    </section>

    <section class="glass-effect p-12 mb-12 fade-in text-center">
        <h2 class="text-3xl font-bold mb-4">Ready to Get Started?</h2>
        <p class="mb-8 opacity-90">Join thousands of professionals who have launched their careers with WiseCrew</p>
        <a href="<?php echo BASE_URL; ?>/pages/jobs.php" class="glass-button primary px-8 py-3 text-lg inline-block">Start Applying Today</a>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

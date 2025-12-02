<?php
require_once __DIR__ . '/../includes/header.php';

$id = $_GET['id'] ?? null;

$internships = [
    [
        'id' => 1,
        'title' => 'Software Development Internship',
        'duration' => '12 Weeks',
        'location' => 'Remote',
        'description' => 'Learn full-stack development working on real projects.',
        'fullDescription' => 'Join our engineering team for 12 weeks and gain hands-on experience building production-level applications. You\'ll work with React, Node.js, and PostgreSQL on features that millions of users interact with daily.',
        'requirements' => [
            'Currently enrolled student or recent graduate',
            'Basic knowledge of JavaScript or Python',
            'Familiarity with Git',
            'Strong communication skills'
        ],
        'responsibilities' => [
            'Build and test features under mentor guidance',
            'Participate in code reviews and team meetings',
            'Document your code and learning',
            'Contribute to team projects'
        ],
        'skills' => 'JavaScript, React, Node.js, PostgreSQL'
    ],
    [
        'id' => 2,
        'title' => 'Product Design Internship',
        'duration' => '12 Weeks',
        'location' => 'Remote',
        'description' => 'Collaborate with designers and build your portfolio.',
        'fullDescription' => 'Work alongside our design team to create beautiful and intuitive user experiences. You\'ll use Figma, conduct user research, and have your work shipped to real users.',
        'requirements' => [
            'Portfolio showcasing design work',
            'Proficiency with Figma',
            'Understanding of UX/UI principles',
            'Attention to detail'
        ],
        'responsibilities' => [
            'Design UI components and screens',
            'Conduct user research and testing',
            'Iterate based on feedback',
            'Build design documentation'
        ],
        'skills' => 'Figma, UI/UX, Prototyping, User Research'
    ],
];

$internship = null;
foreach ($internships as $i) {
    if ($i['id'] == $id) {
        $internship = $i;
        break;
    }
}

if (!$internship) {
    echo '<div class="container mx-auto px-4 py-8"><p class="text-center text-red-500">Internship not found</p></div>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}
?>

<main class="container mx-auto px-4 py-8">
    <a href="<?php echo BASE_URL; ?>/pages/internships.php" class="glass-button mb-8 inline-block">← Back to Internships</a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 fade-in">
            <div class="glass-effect p-8 mb-8">
                <h1 class="text-4xl font-bold mb-4"><?php echo htmlspecialchars($internship['title']); ?></h1>
                <div class="flex gap-3 flex-wrap">
                    <span class="badge"><i class="fas fa-calendar"></i> <?php echo htmlspecialchars($internship['duration']); ?></span>
                    <span class="badge success"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($internship['location']); ?></span>
                </div>
            </div>

            <div class="glass-effect p-8 mb-8 fade-in">
                <h2 class="text-2xl font-bold mb-4">About</h2>
                <p class="text-lg leading-relaxed"><?php echo htmlspecialchars($internship['fullDescription']); ?></p>
            </div>

            <div class="glass-effect p-8 mb-8 fade-in">
                <h2 class="text-2xl font-bold mb-4">Your Responsibilities</h2>
                <ul class="space-y-3">
                    <?php foreach ($internship['responsibilities'] as $resp): ?>
                        <li class="flex items-start gap-3">
                            <i class="fas fa-check text-green-500 mt-1"></i>
                            <span><?php echo htmlspecialchars($resp); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="glass-effect p-8 mb-8 fade-in">
                <h2 class="text-2xl font-bold mb-4">Requirements</h2>
                <ul class="space-y-3">
                    <?php foreach ($internship['requirements'] as $req): ?>
                        <li class="flex items-start gap-3">
                            <i class="fas fa-check text-blue-500 mt-1"></i>
                            <span><?php echo htmlspecialchars($req); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="glass-effect p-8 fade-in">
                <h2 class="text-2xl font-bold mb-4">Skills You'll Use</h2>
                <div class="flex gap-3 flex-wrap">
                    <?php foreach (explode(',', $internship['skills']) as $skill): ?>
                        <span class="bg-blue-500/20 text-blue-600 px-4 py-2 rounded-lg font-semibold"><?php echo htmlspecialchars(trim($skill)); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="fade-in">
            <div class="glass-effect p-8 sticky top-24">
                <h3 class="text-xl font-bold mb-6">Details</h3>

                <div class="mb-6">
                    <p class="text-sm opacity-75 mb-2">Duration</p>
                    <p class="font-semibold"><?php echo htmlspecialchars($internship['duration']); ?></p>
                </div>

                <div class="mb-6">
                    <p class="text-sm opacity-75 mb-2">Location</p>
                    <p class="font-semibold"><?php echo htmlspecialchars($internship['location']); ?></p>
                </div>

                <a href="<?php echo BASE_URL; ?>/pages/internship-application.php?internship_id=<?php echo $internship['id']; ?>" class="glass-button primary w-full text-center py-3 font-bold">Apply Now</a>
                <button class="glass-button w-full mt-4 py-3">Save Internship</button>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

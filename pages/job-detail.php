<?php
require_once __DIR__ . '/../includes/header.php';

$id = $_GET['id'] ?? null;

$jobs = [
    [
        'id' => 1,
        'title' => 'Senior Full Stack Developer',
        'company' => 'WiseCrew',
        'description' => 'We\'re looking for an experienced full stack developer to join our growing team.',
        'fullDescription' => 'We\'re looking for an experienced full stack developer to join our growing team. You\'ll work on cutting-edge technologies and have the opportunity to lead technical initiatives. This role offers the chance to mentor junior developers and shape our technical direction.',
        'department' => 'engineering',
        'level' => 'senior',
        'location' => 'remote',
        'type' => 'Full-time',
        'skills' => 'React, Node.js, PostgreSQL, AWS',
        'salary' => '$150k - $200k',
        'requirements' => [
            '5+ years of experience in full stack development',
            'Strong proficiency with React and Node.js',
            'Experience with PostgreSQL and AWS',
            'Team leadership experience',
            'Strong communication skills'
        ],
        'benefits' => [
            'Competitive salary and equity',
            'Flexible work arrangements',
            'Health insurance',
            'Professional development budget',
            'Collaborative team culture'
        ]
    ],
    [
        'id' => 2,
        'title' => 'Product Designer',
        'company' => 'WiseCrew',
        'description' => 'Join our design team to create beautiful and intuitive user experiences.',
        'fullDescription' => 'Join our design team to create beautiful and intuitive user experiences. You\'ll collaborate with product and engineering teams to bring ideas to life. Your work will directly impact how millions of users interact with our platform.',
        'department' => 'design',
        'level' => 'mid',
        'location' => 'newyork',
        'type' => 'Full-time',
        'skills' => 'Figma, UI/UX, Prototyping, Design Systems',
        'salary' => '$110k - $150k',
        'requirements' => [
            '3+ years of UX/UI design experience',
            'Proficiency with Figma and design tools',
            'Strong portfolio of design work',
            'Experience with design systems',
            'Excellent collaboration skills'
        ],
        'benefits' => [
            'Competitive compensation',
            'Remote work options',
            'Design tools subscription',
            'Conference attendance',
            'Creative freedom'
        ]
    ],
    [
        'id' => 3,
        'title' => 'Junior Backend Developer',
        'company' => 'WiseCrew',
        'description' => 'Start your career as a backend developer with mentorship from senior engineers.',
        'fullDescription' => 'Start your career as a backend developer. We\'ll help you grow your skills while working on real-world projects with mentorship from senior engineers. This is a great opportunity to launch your tech career.',
        'department' => 'engineering',
        'level' => 'junior',
        'location' => 'remote',
        'type' => 'Full-time',
        'skills' => 'Python, Django, PostgreSQL, REST APIs',
        'salary' => '$80k - $110k',
        'requirements' => [
            'Bachelor\'s degree in Computer Science or related field',
            'Knowledge of Python and Django',
            'Understanding of databases and SQL',
            'Git and version control experience',
            'Strong problem-solving skills'
        ],
        'benefits' => [
            'Entry-level salary',
            'Mentorship program',
            'Learning resources',
            'Remote work',
            'Career development'
        ]
    ],
];

$job = null;
foreach ($jobs as $j) {
    if ($j['id'] == $id) {
        $job = $j;
        break;
    }
}

if (!$job) {
    echo '<div class="container mx-auto px-4 py-8"><p class="text-center text-red-500">Job not found</p></div>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}
?>

<main class="container mx-auto px-4 py-8">
    <a href="<?php echo BASE_URL; ?>/pages/jobs.php" class="glass-button mb-8 inline-block">← Back to Jobs</a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 fade-in">
            <div class="glass-effect p-8 mb-8">
                <h1 class="text-4xl font-bold mb-2"><?php echo htmlspecialchars($job['title']); ?></h1>
                <p class="text-xl opacity-75 mb-4"><?php echo htmlspecialchars($job['company']); ?></p>
                <div class="flex gap-3 flex-wrap mb-6">
                    <span class="badge"><?php echo htmlspecialchars($job['level']); ?></span>
                    <span class="badge"><?php echo htmlspecialchars($job['type']); ?></span>
                    <span class="badge"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job['location']); ?></span>
                </div>
            </div>

            <div class="glass-effect p-8 mb-8 fade-in">
                <h2 class="text-2xl font-bold mb-4">About the Role</h2>
                <p class="text-lg leading-relaxed mb-6"><?php echo htmlspecialchars($job['fullDescription']); ?></p>
            </div>

            <div class="glass-effect p-8 mb-8 fade-in">
                <h2 class="text-2xl font-bold mb-4">Requirements</h2>
                <ul class="space-y-3">
                    <?php foreach ($job['requirements'] as $req): ?>
                        <li class="flex items-start gap-3">
                            <i class="fas fa-check text-green-500 mt-1"></i>
                            <span><?php echo htmlspecialchars($req); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="glass-effect p-8 mb-8 fade-in">
                <h2 class="text-2xl font-bold mb-4">Benefits</h2>
                <ul class="space-y-3">
                    <?php foreach ($job['benefits'] as $benefit): ?>
                        <li class="flex items-start gap-3">
                            <i class="fas fa-star text-yellow-500 mt-1"></i>
                            <span><?php echo htmlspecialchars($benefit); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="glass-effect p-8 fade-in">
                <h2 class="text-2xl font-bold mb-4">Required Skills</h2>
                <div class="flex gap-3 flex-wrap">
                    <?php foreach (explode(',', $job['skills']) as $skill): ?>
                        <span class="bg-blue-500/20 text-blue-600 px-4 py-2 rounded-lg font-semibold"><?php echo htmlspecialchars(trim($skill)); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="fade-in">
            <div class="glass-effect p-8 sticky top-24">
                <h3 class="text-xl font-bold mb-6">Job Details</h3>

                <div class="mb-6">
                    <p class="text-sm opacity-75 mb-2">Salary Range</p>
                    <p class="text-xl font-bold"><?php echo htmlspecialchars($job['salary']); ?></p>
                </div>

                <div class="mb-6">
                    <p class="text-sm opacity-75 mb-2">Job Type</p>
                    <p class="font-semibold"><?php echo htmlspecialchars($job['type']); ?></p>
                </div>

                <div class="mb-6">
                    <p class="text-sm opacity-75 mb-2">Location</p>
                    <p class="font-semibold"><?php echo htmlspecialchars($job['location']); ?></p>
                </div>

                <div class="mb-6">
                    <p class="text-sm opacity-75 mb-2">Department</p>
                    <p class="font-semibold"><?php echo htmlspecialchars($job['department']); ?></p>
                </div>

                <a href="<?php echo BASE_URL; ?>/pages/application.php?job_id=<?php echo $job['id']; ?>" class="glass-button primary w-full text-center py-3 font-bold">Apply Now</a>
                <button class="glass-button w-full mt-4 py-3">Save Job</button>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

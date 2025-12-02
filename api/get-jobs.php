<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';

$department = $_POST['department'] ?? '';
$level = $_POST['level'] ?? '';
$location = $_POST['location'] ?? '';

$jobs = [
    [
        'id' => 1,
        'title' => 'Senior Full Stack Developer',
        'company' => 'WiseCrew',
        'description' => 'We\'re looking for an experienced full stack developer to join our growing team. You\'ll work on cutting-edge technologies and have the opportunity to lead technical initiatives.',
        'department' => 'engineering',
        'level' => 'senior',
        'location' => 'remote',
        'type' => 'Full-time',
        'skills' => 'React, Node.js, PostgreSQL, AWS',
        'salary' => '$150k - $200k'
    ],
    [
        'id' => 2,
        'title' => 'Product Designer',
        'company' => 'WiseCrew',
        'description' => 'Join our design team to create beautiful and intuitive user experiences. You\'ll collaborate with product and engineering teams to bring ideas to life.',
        'department' => 'design',
        'level' => 'mid',
        'location' => 'newyork',
        'type' => 'Full-time',
        'skills' => 'Figma, UI/UX, Prototyping, Design Systems',
        'salary' => '$110k - $150k'
    ],
    [
        'id' => 3,
        'title' => 'Junior Backend Developer',
        'company' => 'WiseCrew',
        'description' => 'Start your career as a backend developer. We\'ll help you grow your skills while working on real-world projects with mentorship from senior engineers.',
        'department' => 'engineering',
        'level' => 'junior',
        'location' => 'remote',
        'type' => 'Full-time',
        'skills' => 'Python, Django, PostgreSQL, REST APIs',
        'salary' => '$80k - $110k'
    ],
    [
        'id' => 4,
        'title' => 'Product Manager',
        'company' => 'WiseCrew',
        'description' => 'Lead product strategy and vision. You\'ll work cross-functionally with design, engineering, and marketing to deliver products that users love.',
        'department' => 'product',
        'level' => 'senior',
        'location' => 'sf',
        'type' => 'Full-time',
        'skills' => 'Product Strategy, Analytics, Roadmapping, Leadership',
        'salary' => '$140k - $190k'
    ],
    [
        'id' => 5,
        'title' => 'Sales Executive',
        'company' => 'WiseCrew',
        'description' => 'Build strong client relationships and close deals. You\'ll have the opportunity to grow your sales skills and earn competitive commissions.',
        'department' => 'sales',
        'level' => 'mid',
        'location' => 'london',
        'type' => 'Full-time',
        'skills' => 'Sales, CRM, Negotiation, Customer Relations',
        'salary' => '$80k - $130k'
    ],
    [
        'id' => 6,
        'title' => 'Marketing Manager',
        'company' => 'WiseCrew',
        'description' => 'Lead our marketing initiatives and campaigns. You\'ll work on brand development, content strategy, and digital marketing.',
        'department' => 'marketing',
        'level' => 'mid',
        'location' => 'toronto',
        'type' => 'Full-time',
        'skills' => 'Marketing Strategy, SEO, Content, Analytics',
        'salary' => '$90k - $130k'
    ],
];

$filtered = $jobs;

if (!empty($department)) {
    $filtered = array_filter($filtered, fn($job) => $job['department'] === $department);
}

if (!empty($level)) {
    $filtered = array_filter($filtered, fn($job) => $job['level'] === $level);
}

if (!empty($location)) {
    $filtered = array_filter($filtered, fn($job) => $job['location'] === $location);
}

echo json_encode(array_values($filtered));

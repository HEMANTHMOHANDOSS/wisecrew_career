<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$job_id = $_POST['job_id'] ?? '';
$full_name = $_POST['full_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$location = $_POST['location'] ?? '';
$current_title = $_POST['current_title'] ?? '';
$years_experience = $_POST['years_experience'] ?? '';
$cover_letter = $_POST['cover_letter'] ?? '';
$question_1 = $_POST['question_1'] ?? '';
$question_2 = $_POST['question_2'] ?? '';
$question_3 = $_POST['question_3'] ?? '';

if (empty($full_name) || empty($email) || empty($phone)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
    exit;
}

$_SESSION['applications'] = $_SESSION['applications'] ?? [];

$application = [
    'id' => uniqid(),
    'job_id' => $job_id,
    'full_name' => $full_name,
    'email' => $email,
    'phone' => $phone,
    'location' => $location,
    'current_title' => $current_title,
    'years_experience' => $years_experience,
    'cover_letter' => $cover_letter,
    'question_1' => $question_1,
    'question_2' => $question_2,
    'question_3' => $question_3,
    'status' => 'submitted',
    'submitted_at' => date('Y-m-d H:i:s')
];

$_SESSION['applications'][] = $application;

echo json_encode(['success' => true, 'message' => 'Application submitted successfully']);

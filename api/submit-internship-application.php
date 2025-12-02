<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$internship_id = $_POST['internship_id'] ?? '';
$full_name = $_POST['full_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$linkedin = $_POST['linkedin'] ?? '';
$school = $_POST['school'] ?? '';
$degree = $_POST['degree'] ?? '';
$graduation = $_POST['graduation'] ?? '';
$skills = $_POST['skills'] ?? '';
$question_1 = $_POST['question_1'] ?? '';
$question_2 = $_POST['question_2'] ?? '';
$question_3 = $_POST['question_3'] ?? '';

if (empty($full_name) || empty($email) || empty($phone) || empty($school) || empty($degree)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
    exit;
}

$_SESSION['internship_applications'] = $_SESSION['internship_applications'] ?? [];

$application = [
    'id' => uniqid(),
    'internship_id' => $internship_id,
    'full_name' => $full_name,
    'email' => $email,
    'phone' => $phone,
    'linkedin' => $linkedin,
    'school' => $school,
    'degree' => $degree,
    'graduation' => $graduation,
    'skills' => $skills,
    'question_1' => $question_1,
    'question_2' => $question_2,
    'question_3' => $question_3,
    'status' => 'submitted',
    'submitted_at' => date('Y-m-d H:i:s')
];

$_SESSION['internship_applications'][] = $application;

echo json_encode(['success' => true, 'message' => 'Application submitted successfully']);

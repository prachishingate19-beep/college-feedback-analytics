<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

function fail(string $message, int $status = 400): never {
    http_response_code($status);
    exit($message);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$token = $_POST['csrf_token'] ?? '';
if (!is_string($token) ||
    !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    fail('Invalid form token. Please refresh and try again.', 403);
}

$department = trim((string)($_POST['department'] ?? ''));
$semester = filter_var($_POST['semester'] ?? null, FILTER_VALIDATE_INT);
$teacher = trim((string)($_POST['teacher'] ?? ''));
$teaching = filter_var($_POST['teaching_rating'] ?? null, FILTER_VALIDATE_INT);
$facilities = filter_var($_POST['facility_rating'] ?? null, FILTER_VALIDATE_INT);
$comments = trim((string)($_POST['comments'] ?? ''));

$departments = [
    'MCA', 'BCA', 'Computer Science',
    'Information Technology', 'Commerce'
];

if (!in_array($department, $departments, true) ||
    $semester === false || $semester < 1 || $semester > 8 ||
    $teacher === '' || mb_strlen($teacher) > 100 ||
    $teaching === false || $teaching < 1 || $teaching > 5 ||
    $facilities === false || $facilities < 1 || $facilities > 5 ||
    mb_strlen($comments) > 1500) {
    fail('Please enter valid feedback details.');
}

try {
    $db = getDB();
    $stmt = $db->prepare(
        'INSERT INTO feedback
        (department, semester, teacher, teaching_rating,
         facility_rating, comments)
        VALUES (?, ?, ?, ?, ?, ?)'
    );

    $stmt->execute([
        $department, $semester, $teacher,
        $teaching, $facilities,
        $comments === '' ? null : $comments
    ]);

    unset($_SESSION['csrf_token']);
    header('Location: index.php?success=1');
    exit;
} catch (PDOException $e) {
    error_log('Feedback submission failed: ' . $e->getMessage());
    fail('Unable to save feedback right now. Please try again later.', 500);
}

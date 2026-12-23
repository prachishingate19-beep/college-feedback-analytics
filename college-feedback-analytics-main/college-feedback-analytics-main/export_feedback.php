<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

try {
    $stmt = getDB()->query(
        'SELECT id, department, semester, teacher,
         teaching_rating, facility_rating, comments, created_at
         FROM feedback ORDER BY created_at DESC'
    );

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="college_feedback.csv"');

    $out = fopen('php://output', 'w');
    fputcsv($out, [
        'ID', 'Department', 'Semester', 'Teacher',
        'Teaching Rating', 'Facility Rating', 'Comments', 'Date'
    ]);

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($out, $row);
    }

    fclose($out);
    exit;
} catch (PDOException $e) {
    error_log('CSV export failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Unable to export feedback.');
}

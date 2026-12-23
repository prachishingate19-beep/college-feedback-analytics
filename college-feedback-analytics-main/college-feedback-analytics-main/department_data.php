<?php
require_once __DIR__ . '/config.php';

if (!isset($_SESSION['admin_id'])) {
    http_response_code(401);
    exit;
}

header('Content-Type: application/json; charset=utf-8');

try {
    $stmt = getDB()->query(
        'SELECT department, COUNT(*) AS total
         FROM feedback
         GROUP BY department
         ORDER BY department'
    );

    echo json_encode($stmt->fetchAll());
} catch (PDOException $e) {
    error_log('Department chart query failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Unable to load chart data']);
}

<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

try {
    $db = getDB();

    $total = (int)$db->query(
        'SELECT COUNT(*) FROM feedback'
    )->fetchColumn();

    $average = $db->query(
        'SELECT AVG(teaching_rating) FROM feedback'
    )->fetchColumn();

    $departments = $db->query(
        'SELECT department, COUNT(*) AS total
         FROM feedback
         GROUP BY department
         ORDER BY total DESC'
    )->fetchAll();

    $feedbacks = $db->query(
        'SELECT id, department, semester, teacher,
                teaching_rating, facility_rating,
                comments, created_at
         FROM feedback
         ORDER BY created_at DESC'
    )->fetchAll();

} catch (PDOException $e) {
    error_log('Dashboard error: ' . $e->getMessage());
    http_response_code(500);
    exit('Unable to load dashboard. Please try again later.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .stats {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin: 20px 0;
        }
        .stat {
            flex: 1;
            min-width: 150px;
            padding: 20px;
            background: #eaf2ff;
            border-radius: 10px;
        }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th { background: #164e9b; color: white; }
        .top-links { display: flex; gap: 15px; flex-wrap: wrap; }
    </style>
</head>
<body>
<header>
    <h1>College Feedback & Analytics</h1>
    <p>Administrator Dashboard</p>
</header>

<main class="container">
    <div class="top-links">
        <a href="index.php">Feedback Form</a>
        <a href="export_feedback.php">Export CSV</a>
        <a href="admin_logout.php">Logout</a>
    </div>

    <h2>Welcome, <?= htmlspecialchars(
        (string)($_SESSION['admin_email'] ?? 'Admin'),
        ENT_QUOTES, 'UTF-8'
    ) ?></h2>

    <div class="stats">
        <div class="stat">
            <h3>Total Feedback</h3>
            <p><?= $total ?></p>
        </div>
        <div class="stat">
            <h3>Average Teaching Rating</h3>
            <p><?= $average !== null
                ? number_format((float)$average, 2) . ' / 5'
                : 'No ratings yet' ?></p>
        </div>
    </div>

    <h2>Feedback by Department</h2>
    <?php if (!$departments): ?>
        <p>No feedback submitted yet.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($departments as $department): ?>
                <li>
                    <?= htmlspecialchars(
                        (string)$department['department'],
                        ENT_QUOTES, 'UTF-8'
                    ) ?>:
                    <?= (int)$department['total'] ?> responses
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <h2>All Feedback Responses</h2>
    <div class="table-wrap">
        <table>
<h2>Department-wise Feedback</h2>
<canvas id="departmentChart"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
fetch('department_data.php')
    .then(response => response.json())
    .then(data => {
        new Chart(document.getElementById('departmentChart'), {
            type: 'bar',
            data: {
                labels: data.map(item => item.department),
                datasets: [{
                    label: 'Feedback Responses',
                    data: data.map(item => Number(item.total)),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                }
            }
        });
    });
</script>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Department</th>
                    <th>Semester</th>
                    <th>Teacher</th>
                    <th>Teaching</th>
                    <th>Facilities</th>
                    <th>Comments</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($feedbacks as $f): ?>
                <tr>
                    <td><?= (int)$f['id'] ?></td>
                    <td><?= htmlspecialchars((string)$f['department'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string)$f['semester'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string)$f['teacher'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= (int)$f['teaching_rating'] ?>/5</td>
                    <td><?= (int)$f['facility_rating'] ?>/5</td>
                    <td><?= htmlspecialchars((string)($f['comments'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string)$f['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>

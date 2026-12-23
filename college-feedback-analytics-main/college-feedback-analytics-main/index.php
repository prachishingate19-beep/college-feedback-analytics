
<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Feedback System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>College Feedback & Analytics</h1>
    <p>Your opinion helps us improve</p>
</header>

<main class="container">
    <h2>Student Feedback Form</h2>
    <p>Please share your experience honestly.</p>

    <?php if (isset($_GET['success'])): ?>
        <p class="success">Thank you! Your feedback was submitted.</p>
    <?php endif; ?>

    <form action="submit_feedback.php" method="POST">
        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <label for="department">Department</label>
        <select id="department" name="department" required>
            <option value="">Select department</option>
            <option value="MCA">MCA</option>
            <option value="BCA">BCA</option>
            <option value="Computer Science">Computer Science</option>
            <option value="Information Technology">Information Technology</option>
            <option value="Commerce">Commerce</option>
        </select>

        <label for="semester">Semester</label>
        <select id="semester" name="semester" required>
            <option value="">Select semester</option>
            <?php for ($i = 1; $i <= 8; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
            <?php endfor; ?>
        </select>

        <label for="teacher">Teacher's name</label>
        <input type="text" id="teacher" name="teacher"
               maxlength="100" required>

        <label for="teaching_rating">Teaching quality (1–5)</label>
        <select id="teaching_rating" name="teaching_rating" required>
            <option value="">Choose rating</option>
            <option value="1">1 - Poor</option>
            <option value="2">2 - Fair</option>
            <option value="3">3 - Good</option>
            <option value="4">4 - Very good</option>
            <option value="5">5 - Excellent</option>
        </select>

        <label for="facility_rating">College facilities (1–5)</label>
        <select id="facility_rating" name="facility_rating" required>
            <option value="">Choose rating</option>
            <option value="1">1 - Poor</option>
            <option value="2">2 - Fair</option>
            <option value="3">3 - Good</option>
            <option value="4">4 - Very good</option>
            <option value="5">5 - Excellent</option>
        </select>

        <label for="comments">Comments (optional)</label>
        <textarea id="comments" name="comments"
                  maxlength="1500" rows="4"></textarea>

        <button type="submit">Submit Feedback</button>
    </form>

    <p class="admin-link"><a href="admin_login.php">Admin Login</a></p>
</main>
</body>
</html>

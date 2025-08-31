<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

// Fetch exams assigned to this student
$sql = "SELECT e.id, e.title, e.subject, e.duration_minutes 
        FROM exams e
        INNER JOIN exam_assignments ea ON ea.exam_id = e.id
        WHERE ea.student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$assigned_exams = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../assets/css/student_dashboard.css">
</head>
<body>
    <h2>Welcome Student, <?= htmlspecialchars($name) ?></h2>

    <div class="instructions">
        <h3>📢 Please Read Carefully Before Starting Your Exam:</h3>
        <ul>
            <li>⚠️ Do <strong>not switch tabs</strong> or minimize the window during the exam.</li>
            <li>🕒 The timer starts immediately once you begin.</li>
            <li>📌 Questions will appear one at a time, with navigation buttons.</li>
            <li>✅ Ensure your internet connection is stable.</li>
            <li>🚫 Switching tabs <strong>even once</strong> will automatically submit your exam.</li>
        </ul>
        <p><strong>By clicking "Start Exam", you agree to follow all the instructions above.</strong></p>
    </div>

    <?php if ($assigned_exams->num_rows > 0): ?>
        <form action="take_exam.php" method="POST">
            <label for="exam_id"><strong>🎯 Select an Assigned Exam:</strong></label>
            <select name="exam_id" id="exam_id" required>
                <?php while ($exam = $assigned_exams->fetch_assoc()): ?>
                    <option value="<?= $exam['id'] ?>">
                        <?= htmlspecialchars($exam['title']) ?> (<?= $exam['subject'] ?>) — <?= $exam['duration_minutes'] ?> mins
                    </option>
                <?php endwhile; ?>
            </select>
            <br><br>
            <button type="submit">🚀 Start Selected Exam</button>
        </form>
    <?php else: ?>
        <p><em>No exams assigned to you yet. Please check back later.</em></p>
    <?php endif; ?>

    <div class="extra-actions">
        <a href="student_result_history.php" class="list">📊 View Result History</a>
        <a href="../logout.php" class="list">🚪 Logout</a>
    </div>
</body>
</html>

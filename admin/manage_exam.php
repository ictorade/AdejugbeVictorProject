<?php
session_start();
include '../db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$exams = $conn->query("SELECT * FROM exams ORDER BY date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Exams</title>
    <link rel="stylesheet" href="../assets/css/manage_exam.css">
</head>
<body>
    <h2>📅 Manage Exams</h2>

    <a href="create_exam.php" style="background:#4CAF50; color:white; padding:8px 12px; text-decoration:none; border-radius:4px;">➕ Create New Exam</a>
    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>Title</th>
            <th>Subject</th>
            <th>Date</th>
            <th>Duration (mins)</th>
            <th>Actions</th>
        </tr>
        <?php while ($exam = $exams->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($exam['title']) ?></td>
            <td><?= htmlspecialchars($exam['subject']) ?></td>
            <td><?= $exam['date'] ?></td>
            <td><?= htmlspecialchars($exam['duration_minutes'] ?? 'N/A') ?></td>
            <td>
                <a href="assign_exam.php?exam_id=<?= $exam['id'] ?>">🎯 Assign Students</a> |
                <a href="edit_exam.php?id=<?= $exam['id'] ?>">✏️ Edit</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

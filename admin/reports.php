<?php
session_start();
include '../db.php';

// Check if admin or super admin is logged in
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'super_admin')) {
    header("Location: ../login.php");
    exit();
}

// Fetch Top Scorers
$topQuery = "SELECT s.name, s.department, SUM(r.score) AS total_score
             FROM results r
             JOIN students s ON r.student_id = s.id
             GROUP BY r.student_id
             ORDER BY total_score DESC
             LIMIT 10";
$topResult = $conn->query($topQuery);

// Fetch Pass/Fail Data
$passMark = 5; // Pass mark (5 correct answers total)
$passQuery = "SELECT
                COUNT(DISTINCT student_id) AS total_students,
                SUM(CASE WHEN total_score >= $passMark THEN 1 ELSE 0 END) AS passed,
                SUM(CASE WHEN total_score < $passMark THEN 1 ELSE 0 END) AS failed
              FROM (
                SELECT student_id, SUM(score) AS total_score
                FROM results
                GROUP BY student_id
              ) AS scores";
$passResult = $conn->query($passQuery);
$passData = $passResult->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
    <link rel="stylesheet" href="../assets/css/reports.css">
<head>
    <meta charset="UTF-8">
    <title>Exam Reports</title>
</head>
<body>
    <h2>📊 Top 10 Scorers</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Student Name</th>
                <th>Department</th>
                <th>Total Score</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $topResult->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['department']) ?></td>
                    <td><?= $row['total_score'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <h2>✅ Pass / ❌ Fail Report</h2>
    <p><strong>Total Students:</strong> <?= $passData['total_students'] ?></p>
    <p><strong>✅ Passed:</strong> <?= $passData['passed'] ?></p>
    <p><strong>❌ Failed:</strong> <?= $passData['failed'] ?></p>
</body>
</html>

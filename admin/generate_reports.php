<?php
session_start();
include '../db.php';

// Ensure only Admins & Super Admins can access
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'super_admin' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../login.php");
    exit();
}

// Fetch total students
$totalStudentsQuery = "SELECT COUNT(*) AS total FROM students";
$totalStudentsResult = $conn->query($totalStudentsQuery);
$totalStudents = $totalStudentsResult->fetch_assoc()['total'];

// Fetch pass/fail statistics
$passQuery = "SELECT COUNT(*) AS passed FROM exam_scores WHERE score >= 50";
$passResult = $conn->query($passQuery);
$totalPassed = $passResult->fetch_assoc()['passed'];

$failQuery = "SELECT COUNT(*) AS failed FROM exam_scores WHERE score < 50";
$failResult = $conn->query($failQuery);
$totalFailed = $failResult->fetch_assoc()['failed'];
?>

<!DOCTYPE html>
<html lang="en">
    <link rel="stylesheet" href="../assets/css/generate_reports.css">
<head>
    <meta charset="UTF-8">
    <title>Exam Reports</title>
</head>
<body>
    <h2>Exam Performance Report</h2>
    <p>Total Students: <?php echo $totalStudents; ?></p>
    <p>Students Passed: <?php echo $totalPassed; ?></p>
    <p>Students Failed: <?php echo $totalFailed; ?></p>
</body>
</html>

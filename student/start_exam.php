<?php
session_start();
session_regenerate_id(true);
include '../db.php';

// Ensure student is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}
$student_id = $_SESSION['user_id'];

// Get subjects assigned by admin
$sql = "SELECT subjects FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student || empty($student['subjects'])) {
    die("❌ You are not assigned to any subjects.");
}

$subjects = explode(',', $student['subjects']);

// Prepare questions
$_SESSION['exam_questions'] = [];

foreach ($subjects as $subject) {
    $sql = "SELECT * FROM questions WHERE subject = ? ORDER BY RAND() LIMIT 10";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $subject);
    $stmt->execute();
    $result = $stmt->get_result();

    $_SESSION['exam_questions'] = array_merge($_SESSION['exam_questions'], $result->fetch_all(MYSQLI_ASSOC));
}

shuffle($_SESSION['exam_questions']);

$_SESSION['exam_start_time'] = time();
$_SESSION['exam_duration'] = 30 * 60;

header("Location: take_exam.php");
exit();
?>

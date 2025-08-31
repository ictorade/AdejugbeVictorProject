<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$exam_id = $_POST['exam_id'] ?? null;

if (!$exam_id) {
    die("Exam not selected.");
}

// ✅ Verify this exam is assigned to the student
$verify = $conn->prepare("SELECT * FROM exam_assignments WHERE student_id = ? AND exam_id = ?");
$verify->bind_param("ii", $student_id, $exam_id);
$verify->execute();
$check = $verify->get_result();

if ($check->num_rows === 0) {
    die("❌ This exam is not assigned to you.");
}

// ✅ Fetch exam info
$exam = $conn->query("SELECT * FROM exams WHERE id = $exam_id")->fetch_assoc();
$subject = $exam['subject'];
$duration = $exam['duration_minutes'];

// ✅ Fetch questions *only* from this exam
$stmt = $conn->prepare("SELECT * FROM questions WHERE exam_id = ? ORDER BY RAND()");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$result = $stmt->get_result();

$questions = [];
while ($q = $result->fetch_assoc()) {
    $questions[] = $q;
}

$_SESSION['exam_questions'] = $questions;
$_SESSION['exam_start_time'] = time();
$_SESSION['exam_duration'] = $duration * 60;
$_SESSION['exam_id'] = $exam_id; // store for later if needed

header("Location: exam_interface.php");
exit();

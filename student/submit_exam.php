<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$question_ids = $_POST['question_ids'] ?? [];
$flagged_session = $_SESSION['flagged_questions'] ?? [];
$exam_batch = time(); // unique batch

$total_score = 0;
$max_score = count($question_ids);

// Ensure session array for answers
if (!isset($_SESSION['student_answers'])) {
    $_SESSION['student_answers'] = [];
}

foreach ($question_ids as $question_id) {
    $answer = $_POST['answer_' . $question_id] ?? '';
    $answer = trim($answer);

    $_SESSION['student_answers'][$question_id] = $answer;
    $flagged = isset($flagged_session[$question_id]) ? 1 : 0;

    // Get question details
    $stmt = $conn->prepare("SELECT subject, question_type, correct_option, correct_answer_text FROM questions WHERE id = ?");
    $stmt->bind_param("i", $question_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $q = $result->fetch_assoc();
    if (!$q) continue;

    $subject = $q['subject'];
    $question_type = $q['question_type'];
    $correct = false;
    $score = 0;

    if ($question_type === 'mcq') {
        if (strtoupper($answer) === strtoupper($q['correct_option'])) {
            $correct = true;
            $score = 1;
            $total_score += $score;
        }
    } elseif ($question_type === 'open') {
        $expected = $q['correct_answer_text'] ?? '';
        if (!empty($expected)) {
            similar_text(strtolower($expected), strtolower($answer), $percent);
            if ($percent >= 70) {
                $correct = true;
                $score = 1;
                $total_score += $score;
            }
        }
    }

    // Save result with flag
    $insert = $conn->prepare("INSERT INTO student_answers 
        (student_id, subject, question_id, answer, is_correct, score, question_type, created_at, exam_batch, flagged) 
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?)");
    $insert->bind_param("isissisii", 
        $student_id, $subject, $question_id, $answer, $correct, $score, $question_type, $exam_batch, $flagged);
    $insert->execute();
}

// Send result email
require_once '../send_result_email.php';
$stmt = $conn->prepare("SELECT email, name FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

if ($student && isset($student['email'])) {
    sendResultEmail($student['email'], $student['name'], $total_score, $max_score);
}

// ✅ Clear session-stored answers and flags after submission
unset($_SESSION['student_answers']);
unset($_SESSION['flagged_questions']);
// Redirect to review page
header("Location: exam_review.php?batch=$exam_batch");
exit();

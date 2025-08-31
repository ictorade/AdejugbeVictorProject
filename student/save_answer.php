<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$question_id = $_POST['question_id'] ?? null;
$answer = $_POST['answer'] ?? null;

if ($question_id && $answer) {
    $_SESSION['student_answers'][$question_id] = $answer;
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
}

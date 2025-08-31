<?php
session_start();
include '../db.php'; // Ensure correct path to db.php

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Session expired. Please log in again.']);
    exit;
}

if (!isset($_GET['subject'])) {
    echo json_encode(['error' => 'No subject selected.']);
    exit;
}

$subject = $_GET['subject'];
$user_id = $_SESSION['user_id'];

// Fetch questions for the selected subject
$query = "SELECT id, question_text, option_a, option_b, option_c, option_d FROM questions WHERE subject = ? ORDER BY RAND()";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $subject);
$stmt->execute();
$result = $stmt->get_result();

$questions = [];
while ($row = $result->fetch_assoc()) {
    $questions[] = $row;
}

$stmt->close();
$conn->close();

echo json_encode($questions);

<?php
include '../db.php';

$subject = trim($_POST['subject']);
$question = trim($_POST['question']);
$question_type = $_POST['question_type'];

if ($question_type === 'mcq') {
    $option_a = $_POST['option_a'];
    $option_b = $_POST['option_b'];
    $option_c = $_POST['option_c'];
    $option_d = $_POST['option_d'];
    $correct_option = $_POST['correct_option'];
    $correct_answer_text = null;
} else {
    $option_a = $option_b = $option_c = $option_d = $correct_option = null;
    $correct_answer_text = trim($_POST['correct_answer_text']);
}

$sql = "INSERT INTO questions 
(subject, question, question_type, option_a, option_b, option_c, option_d, correct_option, correct_answer_text) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssss", $subject, $question, $question_type, $option_a, $option_b, $option_c, $option_d, $correct_option, $correct_answer_text);

if ($stmt->execute()) {
    echo "✅ Question added successfully.";
} else {
    echo "❌ Error: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>

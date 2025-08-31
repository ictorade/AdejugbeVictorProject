<?php
session_start();
include '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_SESSION['user_id'];
    $feedback = $_POST['feedback'];

    $sql = "INSERT INTO feedback (student_id, feedback) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $student_id, $feedback);
    $stmt->execute();

    echo "Thank you for your feedback!";
}
?>

<!DOCTYPE html>
<html>
    <link rel="stylesheet" href="../assets/css/exam_feedback.css">
<head>
    <title>Exam Feedback</title>
</head>
<body>
    <h2>Exam Feedback</h2>
    <form method="POST">
        <textarea name="feedback" placeholder="Share your experience..." required></textarea><br>
        <button type="submit">Submit Feedback</button>
    </form>
</body>
</html>

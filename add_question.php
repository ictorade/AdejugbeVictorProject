<?php
session_start();
include '../db.php';

// Ensure only Admins & Super Admins can access
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'super_admin' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../login.php");
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject = $_POST['subject'];
    $question = $_POST['question'];
    $option_a = $_POST['option_a'];
    $option_b = $_POST['option_b'];
    $option_c = $_POST['option_c'];
    $option_d = $_POST['option_d'];
    $correct_option = $_POST['correct_option'];

    $sql = "INSERT INTO questions (subject, question, option_a, option_b, option_c, option_d, correct_option) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $subject, $question, $option_a, $option_b, $option_c, $option_d, $correct_option);

    if ($stmt->execute()) {
        echo "<p style='color: green;'>Question added successfully!</p>";
    } else {
        echo "<p style='color: red;'>Error adding question!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Exam Question</title>
</head>
<body>
    <h2>Add New Question</h2>
    <form method="POST">
        <input type="text" name="subject" placeholder="Subject" required><br><br>
        <textarea name="question" placeholder="Enter the question" required></textarea><br><br>
        <input type="text" name="option_a" placeholder="Option A" required><br><br>
        <input type="text" name="option_b" placeholder="Option B" required><br><br>
        <input type="text" name="option_c" placeholder="Option C" required><br><br>
        <input type="text" name="option_d" placeholder="Option D" required><br><br>
        <select name="correct_option" required>
            <option value="A">Option A</option>
            <option value="B">Option B</option>
            <option value="C">Option C</option>
            <option value="D">Option D</option>
        </select><br><br>
        <button type="submit">Add Question</button>
    </form>
    <br>
    <a href="manage_questions.php">Back to Question Management</a>
</body>
</html>

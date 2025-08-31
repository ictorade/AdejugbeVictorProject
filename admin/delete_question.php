<?php
session_start();
include '../db.php';

// Ensure only Admins & Super Admins can delete questions
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'super_admin' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../login.php");
    exit();
}

// Delete question
if (isset($_GET['id'])) {
    $question_id = $_GET['id'];
    $sql = "DELETE FROM questions WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $question_id);

    if ($stmt->execute()) {
        header("Location: manage_questions.php");
        exit();
    } else {
        echo "Error deleting question.";
    }
}
?>

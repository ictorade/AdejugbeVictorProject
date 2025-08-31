<?php
session_start();
include '../db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $subject = $_POST['subject'];
    $date = $_POST['date'];
    $duration = $_POST['duration'];

    $stmt = $conn->prepare("UPDATE exams SET title = ?, subject = ?, date = ?, duration_minutes = ? WHERE id = ?");
    $stmt->bind_param("sssii", $title, $subject, $date, $duration, $id);
    
    if ($stmt->execute()) {
        header("Location: manage_exams.php?updated=1");
        exit();
    } else {
        echo "Error updating exam.";
    }
}
?>

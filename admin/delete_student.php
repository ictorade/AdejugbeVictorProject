<?php
session_start();
include '../db.php';

// Ensure only Admins & Super Admins can delete students
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'super_admin' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../login.php");
    exit();
}

// Check if student ID is provided
if (isset($_GET['id'])) {
    $student_id = $_GET['id'];

    $logAction = "Admin deleted student ID: $student_id";
    $logQuery = "INSERT INTO admin_logs (admin_id, action) VALUES (?, ?)";
    $stmt = $conn->prepare($logQuery);
    $stmt->bind_param("is", $_SESSION['user_id'], $logAction);
    $stmt->execute();
    

    if ($stmt->execute()) {
        header("Location: manage_students.php");
        exit();
    } else {
        echo "Error deleting student.";
    }
}
?>

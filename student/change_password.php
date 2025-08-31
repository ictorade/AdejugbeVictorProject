<?php
session_start();
include '../db.php';

// Ensure student is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];

    $student_id = $_SESSION['user_id'];

    // Fetch current hashed password
    $sql = "SELECT password FROM students WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();

    if ($student && password_verify($current_password, $student['password'])) {
        // Update new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE students SET password = ? WHERE id = ?");
        $update->bind_param("si", $hashed_password, $student_id);
        $update->execute();
        echo "Password changed successfully!";
    } else {
        echo "Current password is incorrect!";
    }
}
?>

<!DOCTYPE html>
<html>
    <link rel="stylesheet" href="../assets/css/change_password.css">
<head>
    <title>Change Password (Student)</title>
</head>
<body>
<h2>Change Password (Student)</h2>
<form method="POST">
    <input type="password" name="current_password" placeholder="Current Password" required><br><br>
    <input type="password" name="new_password" placeholder="New Password" required><br><br>
    <button type="submit">Change Password</button>
</form>
</body>
</html>

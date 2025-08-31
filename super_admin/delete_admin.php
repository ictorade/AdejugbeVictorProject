<?php
session_start();
include '../db.php';

// Ensure only Super Admin can delete admins
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super_admin') {
    header("Location: ../login.php");
    exit();
}

// Check if admin ID is provided
if (isset($_GET['id'])) {
    $admin_id = $_GET['id'];

    // Prevent deleting Super Admin
    $sql = "DELETE FROM admins WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $admin_id);

    if ($stmt->execute()) {
        header("Location: manage_admins.php");
        exit();
    } else {
        echo "Error deleting admin.";
    }
}
?>

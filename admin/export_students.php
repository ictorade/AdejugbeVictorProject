<?php
session_start();
include '../db.php';

// Ensure only Admins & Super Admins can access
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'super_admin' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../login.php");
    exit();
}

// Set headers for CSV file download
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=students.csv");

$output = fopen("php://output", "w");
fputcsv($output, ["ID", "Name", "Email", "Department"]);

$sql = "SELECT id, name, email, department FROM students";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
exit();
?>

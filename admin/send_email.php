<?php
session_start();
include '../db.php';

if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'super_admin' && $_SESSION['role'] !== 'admin')) {
    exit("Unauthorized access");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $sql = "SELECT email FROM students";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        mail($row['email'], $subject, $message, "From: admin@cbt_exam.com");
    }

    echo "Emails sent successfully!";
}
?>

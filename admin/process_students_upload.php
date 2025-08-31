<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'super_admin')) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];

    if (($handle = fopen($file, 'r')) !== false) {
        $row = 0;
        $successCount = 0;
        $errorCount = 0;

        while (($data = fgetcsv($handle, 1000, ',')) !== false) {
            // Skip header row
            if ($row === 0) {
                $row++;
                continue;
            }

            $name = trim($data[0] ?? '');
            $email = trim($data[1] ?? '');
            $raw_password = trim($data[2] ?? '');
            $department = trim($data[3] ?? '');

            if (!empty($name) && !empty($email) && !empty($raw_password) && !empty($department)) {
                $password = password_hash($raw_password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("INSERT INTO students (name, email, password, department) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $name, $email, $password, $department);

                if ($stmt->execute()) {
                    $successCount++;
                } else {
                    $errorCount++;
                }
            } else {
                $errorCount++;
            }

            $row++;
        }
        fclose($handle);

        $_SESSION['success'] = "$successCount student(s) uploaded successfully. $errorCount row(s) skipped due to missing data.";
    } else {
        $_SESSION['error'] = "Could not open file.";
    }
} else {
    $_SESSION['error'] = "Invalid request.";
}

header("Location: upload_student.php");
exit();

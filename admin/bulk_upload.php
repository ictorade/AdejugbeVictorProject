<?php
session_start();
include '../db.php';

// Ensure only Admins & Super Admins can access
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'super_admin' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER[    "REQUEST_METHOD"] == "POST" && isset($_FILES["csv_file"])) {
    $file = $_FILES["csv_file"]["tmp_name"];

    if (($handle = fopen($file, "r")) !== FALSE) {
        fgetcsv($handle); // Skip the first row (CSV headers)

        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $subject = $data[0] ;
            $question = $data[1];
            $option_a = $data[2];
            $option_b = $data[3];
            $option_c = $data[4];
            $option_d = $data[5];
            $correct_option = strtoupper($data[6]); // Ensure it's uppercase (A, B, C, D)

            $sql = "INSERT INTO questions (subject, question, option_a, option_b, option_c, option_d, correct_option) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssss", $subject, $question, $option_a, $option_b, $option_c, $option_d, $correct_option);
            $stmt->execute();
        }

        fclose($handle);
        echo "<p style='color: green;'>Questions uploaded successfully!</p>";
    } else {
        echo "<p style='color: red;'>Error reading the file!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bulk Upload Questions</title>
    <link rel="stylesheet" href="../assets/css/bulk_upload.css">
</head>
<body>

    <h2>📤 Bulk Upload Questions</h2>

    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="csv_file" accept=".csv" required><br><br>
        <button type="submit">Upload Questions</button>
    </form>
<br>
    <a href="manage_questions.php">← Back to Question Management</a>

</body>
</html>

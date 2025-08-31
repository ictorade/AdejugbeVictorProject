<?php
session_start();
include '../db.php';

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=data_export.csv");

$output = fopen("php://output", "w");
$type = isset($_GET['type']) ? $_GET['type'] : '';

if ($type == "students") {
    fputcsv($output, ["ID", "Name", "Email", "Department"]);
    $result = $conn->query("SELECT id, name, email, department FROM students");
} elseif ($type == "questions") {
    fputcsv($output, ["ID", "Subject", "Question", "Option A", "Option B", "Option C", "Option D", "Correct Answer"]);
    $result = $conn->query("SELECT id, subject, question, option_a, option_b, option_c, option_d, correct_option FROM questions");
} else {
    exit();
}

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}
fclose($output);
exit();
?>

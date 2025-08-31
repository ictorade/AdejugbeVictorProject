<?php
require_once '../db.php';

$sql = "SELECT department, COUNT(*) AS count FROM students GROUP BY department";
$result = $conn->query($sql);

$departments = [];
$counts = [];

while ($row = $result->fetch_assoc()) {
    $departments[] = $row['department'];
    $counts[] = (int)$row['count'];
}

echo json_encode([
    'departments' => $departments,
    'counts' => $counts
]);

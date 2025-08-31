<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Fetch all batches for this student
$sql = "SELECT exam_batch, COUNT(*) AS total, SUM(score) AS correct, MAX(created_at) AS exam_date
        FROM student_answers
        WHERE student_id = ?
        GROUP BY exam_batch
        ORDER BY exam_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html>
    <link rel="stylesheet" href="../assets/css/student_result_history.css">
<head>
    <title>Result History</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>📈 Your Exam Result History</h2>
    <table>
        <thead>
            <tr>
                <th>Exam Date</th>
                <th>Total Questions</th>
                <th>Correct</th>
                <th>Percentage</th>
                <th>View</th>
            </tr>
        </thead>
        <tbody>
                <?php while ($row = $result->fetch_assoc()): 
                 $percent = $row['total'] > 0 ? round(($row['correct'] / $row['total']) * 100) : 0;

                  // Assign class based on performance
                  $percentClass = $percent >= 75 ? 'high' : ($percent >= 50 ? 'medium' : 'low');
                ?>
     <tr>
        <td data-label="Date"><?= date("M d, Y H:i A", strtotime($row['exam_date'])) ?></td>
        <td data-label="Total"><?= $row['total'] ?></td>
        <td data-label="Correct"><?= $row['correct'] ?></td>
        <td data-label="Percentage" class="<?= $percentClass ?>"><?= $percent ?></td>
        <td data-label="View"><a href="student_result_details.php?batch=<?= $row['exam_batch'] ?>">View</a></td>
    </tr>
<?php endwhile; ?>
</tbody>
</table>
</body>
</html>

<?php
session_start();
include '../db.php';

// Optional: Only allow Super Admins
// if ($_SESSION['role'] !== 'super_admin') { die("Access denied."); }

$sql = "SELECT sa.student_id, s.full_name, sa.subject, 
               SUM(sa.score) as total_score, 
               COUNT(sa.question_id) as total_questions 
        FROM student_answers sa
        JOIN students s ON sa.student_id = s.id
        GROUP BY sa.student_id, sa.subject
        ORDER BY sa.student_id, sa.subject";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
    <link rel="stylesheet" href="../assets/css/admin_result.css">
<head>
    <title>Student Exam Results</title>
    <style>
        table { border-collapse: collapse; width: 90%; margin: 20px auto; }
        th, td { border: 1px solid #aaa; padding: 10px; text-align: center; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Student Exam Results</h2>
    <table>
        <tr>
            <th>Student ID</th>
            <th>Student Name</th>
            <th>Subject</th>
            <th>Score</th>
            <th>Total Questions</th>
            <th>Result</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): 
            $pass_mark = ceil($row['total_questions'] * 0.5); // Pass if 50%+
            $status = ($row['total_score'] >= $pass_mark) ? 'Pass' : 'Fail';
        ?>
        <tr>
          <td data-label="Student ID"><?= $row['student_id'] ?></td>
          <td data-label="Student Name"><?= htmlspecialchars($row['full_name']) ?></td>
         <td data-label="Subject"><?= htmlspecialchars($row['subject']) ?></td>
         <td data-label="Score"><?= $row['total_score'] ?></td>
         <td data-label="Total Questions"><?= $row['total_questions'] ?></td>
         <td data-label="Result">
          <span class="<?= $status === 'Pass' ? 'pass' : 'fail' ?>"><?= $status ?></span>
        </td>
        </tr>

        <?php endwhile; ?>
    </table>
</body>
</html>

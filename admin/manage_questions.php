<?php
session_start();
include '../db.php';

// Ensure only Admins & Super Admins can access
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'super_admin' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../login.php");
    exit();
}

// Fetch all questions
$sql = "SELECT * FROM questions ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
    <link rel="stylesheet" href="../assets/css/manage_questions.css">
<head>
    <meta charset="UTF-8">
    <title>Manage Exam Questions</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <h2>Manage Exam Questions</h2>
    <nav>
    <ul>
        <li><a href="add_question.php">Add New Question</a></li>
        <li><a href="bulk_upload.php">Bulk Upload Questions</a></li>
        <li><a href="../admin/admin_dashboard.php">Back to Dashboard</a></li>
    </ul>
</nav>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Subject</th>
            <th>Question</th>
            <th>Options</th>
            <th>Correct Answer</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['subject']; ?></td>
                <td><?php echo $row['question']; ?></td>
                <td>
                    A) <?php echo $row['option_a']; ?><br>
                    B) <?php echo $row['option_b']; ?><br>
                    C) <?php echo $row['option_c']; ?><br>
                    D) <?php echo $row['option_d']; ?>
                </td>
                <td><?php echo $row['correct_option']; ?></td>
                <td>
                    <a href="delete_question.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>

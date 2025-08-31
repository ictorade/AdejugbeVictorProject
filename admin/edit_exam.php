<?php
session_start();
include '../db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$exam_id = $_GET['id'] ?? null;
if (!$exam_id) {
    echo "Invalid exam ID.";
    exit();
}

// Fetch exam details
$stmt = $conn->prepare("SELECT * FROM exams WHERE id = ?");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$result = $stmt->get_result();
$exam = $result->fetch_assoc();

if (!$exam) {
    echo "Exam not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Exam</title>
    <link rel="stylesheet" href="../assets/css/edit_exam.css">
</head>
<body>
    <h2>✏️ Edit Exam</h2>

    <form action="update_exam.php" method="POST">
        <input type="hidden" name="id" value="<?= $exam['id'] ?>">
        
        <label>Exam Title: <input type="text" name="title" value="<?= htmlspecialchars($exam['title']) ?>" required></label><br>
        <label>Subject: <input type="text" name="subject" value="<?= htmlspecialchars($exam['subject']) ?>" required></label><br>
        <label>Date: <input type="date" name="date" value="<?= $exam['date'] ?>" required></label><br>
        <label>Duration (minutes): <input type="number" name="duration" value="<?= $exam['duration_minutes'] ?>" required></label><br>
        
        <button type="submit">💾 Save Changes</button>
        <a href="manage_exam.php">🔙 Cancel</a>
    </form>
</body>
</html>

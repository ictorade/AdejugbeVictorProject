<?php
include '../db.php';
$exams = $conn->query("SELECT * FROM exams");
$students = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assign Exam</title>
    <link rel="stylesheet" href="../assets/css/assign_exam.css">
</head>
<body>

<h2 style="text-align:center; color:#2c3e50;">🎯 Assign Students to Exam</h2>

<form method="POST" action="save_assignment.php">
    <label for="exam_id">Select Exam:</label>
    <select name="exam_id" id="exam_id" required>
        <option value="">-- Choose Exam --</option>
        <?php while ($exam = $exams->fetch_assoc()): ?>
            <option value="<?= $exam['id'] ?>">
                <?= htmlspecialchars($exam['title']) ?> (<?= htmlspecialchars($exam['subject']) ?>)
            </option>
        <?php endwhile; ?>
    </select>

    <label>Select Students:</label>
    <div class="checkbox-group">
        <?php while ($stu = $students->fetch_assoc()): ?>
            <label>
                <input type="checkbox" name="student_ids[]" value="<?= $stu['id'] ?>">
                <?= htmlspecialchars($stu['name']) ?> (ID: <?= $stu['id'] ?>)
            </label><br>
        <?php endwhile; ?>
    </div>

    <button type="submit">✅ Assign Selected Students</button>
</form>

</body>
</html>

<?php
include '../db.php';
$title = $_POST['title'];
$subject = $_POST['subject'];
$date = $_POST['date'];
$duration = $_POST['duration'];

$stmt = $conn->prepare("INSERT INTO exams (title, subject, date, duration) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $title, $subject, $date, $duration);
$stmt->execute();

echo "<script>
    alert('✅ Exam created successfully!');
    window.location.href = 'create_exam.php';
</script>";
exit();
?>
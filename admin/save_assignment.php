<?php
include '../db.php';
$exam_id = $_POST['exam_id'];
$student_ids = $_POST['student_ids'];

foreach ($student_ids as $sid) {
    $stmt = $conn->prepare("INSERT INTO exam_assignments (exam_id, student_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $exam_id, $sid);
    $stmt->execute();
}
echo "<script>
    alert('✅ Students successfully assigned to exam!');
    window.location.href = 'assign_exam.php';
</script>";
exit();
?>

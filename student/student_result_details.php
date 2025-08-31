<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$batch = $_GET['batch'] ?? null;

if (!$batch) {
    die("Invalid exam batch.");
}

$sql = "SELECT sa.*, q.question, q.option_a, q.option_b, q.option_c, q.option_d, q.correct_option 
        FROM student_answers sa
        JOIN questions q ON sa.question_id = q.id
        WHERE sa.student_id = ? AND sa.exam_batch = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $student_id, $batch);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
    <link rel="stylesheet" href="../assets/css/student_result_details.css">

<head>
    <title>Exam Details</title>
</head>
<body>
    <h2>📝 Exam Details</h2>

    <?php
    $count = 1;
    while ($row = $result->fetch_assoc()):
        $status = $row['is_correct'] ? 'correct' : 'wrong';
        $studentAnswer = strtoupper($row['answer']);
        $correctAnswer = strtoupper($row['correct_option']);
    ?>
        <div class="question-block">
            <p><strong>Q<?= $count++ ?>:</strong> <?= htmlspecialchars($row['question']) ?></p>
            <ul>
                <?php foreach (['A', 'B', 'C', 'D'] as $opt): 
                    $text = $row["option_" . strtolower($opt)];
                    $highlight = '';
                    if ($opt === $studentAnswer) {
                        $highlight = $status === 'correct' ? 'correct' : 'wrong';
                    } elseif ($opt === $correctAnswer && $opt !== $studentAnswer) {
                        $highlight = 'correct';
                    }
                ?>
                    <li class="<?= $highlight ?>"><?= $opt ?>. <?= htmlspecialchars($text) ?></li>
                <?php endforeach; ?>
            </ul>
            <p>Status: <strong class="<?= $status ?>"><?= strtoupper($status) ?></strong></p>
        </div>
    <?php endwhile; ?>
    
    <p><a href="student_result_history.php">← Back to Result History</a></p>
</body>
</html>

<?php
session_start();
include '../db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php");
    exit();
}

$questions = $_SESSION['questions'];
$answers = $_SESSION['answers'] ?? [];
$flags = $_SESSION['flags'] ?? [];

$total_questions = count($questions);
$student_id = $_SESSION['student_id'];

$answered_count = 0;
foreach ($questions as $index => $q) {
    if (!empty($answers[$index])) {
        $answered_count++;
    }
}
// Final submission logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_final'])) {
    foreach ($questions as $index => $q) {
        $question_id = $q['id'];
        $subject = $q['subject'];
        $given_answer = $answers[$index] ?? null;
        $is_correct = 0;
        $score = 0;

        if ($q['question_type'] === 'mcq') {
            if ($given_answer && strtoupper($given_answer) === strtoupper($q['correct_option'])) {
                $is_correct = 1;
                $score = 1;
            }
        } else {
            // Open answer comparison using PHP similarity
            $expected = strtolower(trim($q['correct_answer_text']));
            $student_input = strtolower(trim($given_answer));
            similar_text($expected, $student_input, $percent);
            if ($percent >= 70) {
                $is_correct = 1;
                $score = 1;
            }
        }

        $stmt = $conn->prepare("INSERT INTO student_answers 
            (student_id, subject, question_id, answer, is_correct, score, question_type, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("isissis", 
            $student_id, 
            $subject, 
            $question_id, 
            $given_answer, 
            $is_correct, 
            $score, 
            $q['question_type']
        );
        $stmt->execute();
    }
        $answered_count = 0;
    foreach ($questions as $index => $q) {
     if (!empty($answers[$index])) {
        $answered_count++;
    }
}
    // Clear session data for the exam
    unset($_SESSION['questions'], $_SESSION['answers'], $_SESSION['flags']);

    // Redirect to result or thank-you page
    header("Location: exam_result.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Review & Submit</title>
    <link rel="stylesheet" href="../assets/css/review_submit.css">
</head>
<body>
    <h2>Review Your Answers</h2>
    <div class="review-container">
        <div class="progress-bar-container">
            <label>Progress:</label>
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?= round(($answered_count / max(1, count($questions))) * 100, 2) ?>%;"></div>
            </div>
            <small><?= $answered_count ?> of <?= count($questions) ?> answered</small>
        </div>

        <form method="post">
            <ul class="question-list">
                <?php foreach ($questions as $index => $q): 
                    $status = 'unanswered';
                    if (!empty($answers[$index])) $status = 'answered';
                    if (!empty($flags[$index])) $status = 'flagged';
                ?>
                    <li>
                        <strong>Question <?= $index + 1 ?>:</strong>
                        <span class="badge <?= $status ?>"><?= ucfirst($status) ?></span>
                        <a class="edit-link" href="exam_interface.php?q=<?= $index ?>">✏️ Edit</a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="submit-wrapper">
                <button type="submit" name="submit_final" onclick="return confirm('Are you sure you want to submit your exam?')">
                    ✅ Submit Final Exam
                </button>
            </div>
        </form>
    </div>
</body>
</html>

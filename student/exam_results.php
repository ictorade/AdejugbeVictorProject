<?php
session_start();
include '../db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch all answers by this student
$sql = "SELECT * FROM student_answers WHERE student_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
$correct = 0;
$wrong = 0;

$answers = [];

while ($row = $result->fetch_assoc()) {
    $answers[] = $row;
    $total++;
    if ($row['is_correct']) {
        $correct++;
    } else {
        $wrong++;
    }
}
// 1. Fetch student email
$email_sql = "SELECT email, full_name FROM students WHERE id = ?";
$email_stmt = $conn->prepare($email_sql);
$email_stmt->bind_param("i", $student_id);
$email_stmt->execute();
$email_result = $email_stmt->get_result();

if ($email_row = $email_result->fetch_assoc()) {
    $student_email = $email_row['email'];
    $student_name = $email_row['full_name'];

    // 2. Compose result email
    $subject = "Your Exam Result Summary";
    $message = "Hello $student_name,\n\n";
    $message .= "Here is your exam summary:\n";
    $message .= "Total Questions: $total\n";
    $message .= "Correct Answers: $correct\n";
    $message .= "Wrong Answers: $wrong\n";
    $message .= "Score: $correct/$total\n";
    $message .= "Percentage: " . round(($correct / max(1, $total)) * 100, 2) . "%\n\n";
    $message .= "Thank you for taking the exam!\n\n";
    $message .= "Best regards,\nExam Portal Team";

    $headers = "From: no-reply@examportal.com";

    // 3. Send the email
    mail($student_email, $subject, $message, $headers);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Exam Result</title>
    <link rel="stylesheet" href="../assets/css/exam_results.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="result-container">
        <h2>🎓 Exam Result Summary</h2>
        <div class="summary">
            <canvas id="resultChart" width="400" height="200"></canvas>
            <p>Total Questions: <strong><?= $total ?></strong></p>
            <p>Correct Answers: <strong class="correct"><?= $correct ?></strong></p>
            <p>Wrong Answers: <strong class="wrong"><?= $wrong ?></strong></p>
            <p>Your Score: <strong><?= $correct ?>/<?= $total ?></strong></p>
            <p>Percentage: <strong><?= round(($correct / max(1, $total)) * 100, 2) ?>%</strong></p>
        </div>

        <div class="feedback-section">
            <h3>📋 Detailed Feedback</h3>
            <ol class="feedback-list">
                <?php foreach ($answers as $a): ?>
                    <li>
                        <p><strong>Subject:</strong> <?= htmlspecialchars($a['subject']) ?></p>
                        <p><strong>Your Answer:</strong> <?= htmlspecialchars($a['answer']) ?></p>
                        <p><strong>Status:</strong> 
                            <?php if ($a['is_correct']): ?>
                                <span class="correct">✅ Correct</span>
                            <?php else: ?>
                                <span class="wrong">❌ Wrong</span>
                            <?php endif; ?>
                        </p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
        <div class="btn-wrapper">
    <button onclick="window.print()" class="btn-print">🖨️ Print / Export as PDF</button>
        </div>


        <div class="btn-wrapper">
            <a href="student_dashboard.php" class="btn-back">🏠 Back to Dashboard</a>
        </div>
    </div>
    <script>
    const ctx = document.getElementById('resultChart').getContext('2d');
    const resultChart = new Chart(ctx, {
        type: 'doughnut', // Try 'bar' or 'pie' too
        data: {
            labels: ['Correct', 'Wrong'],
            datasets: [{
                label: 'Exam Performance',
                data: [<?= $correct ?>, <?= $wrong ?>],
                backgroundColor: ['#10b981', '#ef4444'],
                borderColor: ['#059669', '#dc2626'],
                borderWidth: 1
            }]
        },
        options: {
            plugins: {
                title: {
                    display: true,
                    text: 'Performance Overview',
                    font: { size: 18 }
                },
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
</body>
</html>

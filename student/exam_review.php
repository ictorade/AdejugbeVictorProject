<?php
session_start();
include '../db.php';

// Ensure student is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$batch = $_GET['batch'] ?? null;

if (!$batch) {
    die("Missing exam batch reference.");
}

// Fetch answers from only this batch
$sql = "SELECT subject, answer, is_correct FROM student_answers 
        WHERE student_id = ? AND exam_batch = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $student_id, $batch);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
$correct = 0;
$wrong = 0;

while ($row = $result->fetch_assoc()) {
    $total++;
    if ($row['is_correct']) {
        $correct++;
    } else {
        $wrong++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exam Review</title>
    <link rel="stylesheet" href="../assets/css/exam_review.css">
</head>
<body>
    <div class="review-container">
        <h2>📝 Exam Review</h2>
        <div class="summary">
            <p><strong>Total Questions:</strong> <?= $total ?></p>
            <p><strong>Correct Answers:</strong> <span class="correct"><?= $correct ?></span></p>
            <p><strong>Wrong Answers:</strong> <span class="wrong"><?= $wrong ?></span></p>
            <p><strong>Score:</strong> <?= $correct ?>/<?= max(1, $total) ?> (<?= round(($correct / max(1, $total)) * 100, 2) ?>%)</p>
        </div>
        <!-- Score Badge -->
    <div class="score-badge">
    <div class="badge-circle">
        <span><?= round(($correct / max(1, $total)) * 100, 2) ?>%</span>
    </div>
    <p class="rank-label">
        <?php
            $percent = ($correct / max(1, $total)) * 100;
            if ($percent >= 90) echo "🥇 Excellent";
            elseif ($percent >= 75) echo "🥈 Very Good";
            elseif ($percent >= 50) echo "🥉 Good";
            else echo "🔄 Needs Improvement";
        ?>
    </p>
    </div>

    <!-- Chart -->
    <canvas id="resultChart" width="400" height="400"></canvas>


        <div class="btn-group">
            <a href="student_dashboard.php" class="btn-back">⬅️ Back to Dashboard</a>
        </div>
    </div>
    <!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('resultChart').getContext('2d');
    const resultChart = new Chart(ctx, {
        type: 'doughnut',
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
                    text: 'Performance Breakdown',
                    font: {
                        size: 18
                    }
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
<?php
// ✅ Cleanup: Clear all exam-related session data
unset($_SESSION['student_answers']);
unset($_SESSION['exam_questions']);
unset($_SESSION['exam_start_time']);
unset($_SESSION['exam_duration']);
?>
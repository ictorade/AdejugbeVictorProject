<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'super_admin')) {
    header("Location: ../login.php");
    exit();
}

// Handle filters
$subjectFilter = $_GET['subject'] ?? '';
$batchFilter = $_GET['batch'] ?? '';
$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';

$where = "WHERE 1";
if (!empty($subjectFilter)) {
    $where .= " AND q.subject = '" . $conn->real_escape_string($subjectFilter) . "'";
}
if (!empty($batchFilter)) {
    $where .= " AND sa.exam_batch = '" . $conn->real_escape_string($batchFilter) . "'";
}
if (!empty($startDate) && !empty($endDate)) {
    $where .= " AND sa.created_at BETWEEN '" . $conn->real_escape_string($startDate) . " 00:00:00' AND '" . $conn->real_escape_string($endDate) . " 23:59:59'";
}

// Aggregate result per student
$sql = "SELECT s.name, s.email, sa.student_id, 
            SUM(sa.score) AS total_score,
            COUNT(sa.id) AS total_questions,
            SUM(sa.is_correct) AS total_correct,
            ROUND((SUM(sa.is_correct)/COUNT(sa.id))*100, 2) AS percentage
        FROM student_answers sa
        JOIN students s ON s.id = sa.student_id
        JOIN questions q ON q.id = sa.question_id
        $where
        GROUP BY sa.student_id
        ORDER BY total_score DESC";
$result = $conn->query($sql);

$students = [];
$passCount = 0;
$failCount = 0;

while ($row = $result->fetch_assoc()) {
    $students[] = $row;
    if ($row['percentage'] >= 50) {
        $passCount++;
    } else {
        $failCount++;
    }
}

// Fetch subjects and batches for dropdown
$subjects = $conn->query("SELECT DISTINCT subject FROM questions");
$batches = $conn->query("SELECT DISTINCT exam_batch FROM student_answers ORDER BY exam_batch DESC");
?>

<!DOCTYPE html>
<html lang="en">
    <link rel="stylesheet" href="../assets/css/admin_analytics.css">
<head>
    <meta charset="UTF-8">
    <title>Admin Analytics Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<h2>📊 Admin Analytics Dashboard</h2>

<div class="filters">
    <form method="GET">
        <label>Subject:
            <select name="subject">
                <option value="">All</option>
                <?php while ($sub = $subjects->fetch_assoc()): ?>
                    <option value="<?= $sub['subject'] ?>" <?= $subjectFilter === $sub['subject'] ? 'selected' : '' ?>
                    ><?= $sub['subject'] ?></option>
                <?php endwhile; ?>
            </select>
        </label>
        <label>Exam Batch:
            <select name="batch">
                <option value="">All</option>
                <?php while ($b = $batches->fetch_assoc()): ?>
                    <option value="<?= $b['exam_batch'] ?>" <?= $batchFilter == $b['exam_batch'] ? 'selected' : '' ?>>
                        <?= $b['exam_batch'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </label>
        <label>Date Range:
            <input type="date" name="start_date" value="<?= htmlspecialchars($startDate) ?>">
            to
            <input type="date" name="end_date" value="<?= htmlspecialchars($endDate) ?>">
        </label>
        <button type="submit">Apply Filters</button>
        <button onclick="window.print()">🖨️ Export PDF</button>
    </form>
</div>

<div style="display: flex;">
    <div style="width: 40%;">
        <canvas id="pieChart" width="300" height="300"></canvas>
    </div>
    <div style="width: 60%;">
        <canvas id="barChart" width="600" height="300"></canvas>
    </div>
</div>

<h3>📋 Student Ranking</h3>
<table>
    <thead>
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Total Score</th>
        <th>Correct</th>
        <th>Total Questions</th>
        <th>Percentage</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($students as $index => $student): 
            $percent = $student['percentage'];
             $percentClass = $percent >= 75 ? 'high' : ($percent >= 50 ? 'medium' : 'low');
    ?>
        <tr>
            <td><?= $index + 1 ?></td>
            <td><?= htmlspecialchars($student['name']) ?></td>
            <td><?= htmlspecialchars($student['email']) ?></td>
            <td><?= $student['total_score'] ?></td>
            <td><?= $student['total_correct'] ?></td>
            <td><?= $student['total_questions'] ?></td>
            <td class="<?= $percentClass ?>"><?= $student['percentage'] ?>%</td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<script>
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: ['Pass', 'Fail'],
            datasets: [{
                label: 'Pass/Fail %',
                data: [<?= $passCount ?>, <?= $failCount ?>],
                backgroundColor: ['#16a34a', '#dc2626']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    const barCtx = document.getElementById('barChart').getContext('2d');
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($students, 'name')) ?>,
            datasets: [{
                label: 'Total Score',
                data: <?= json_encode(array_column($students, 'total_score')) ?>,
                backgroundColor: '#3b82f6',
                borderRadius: 5,
                barThickness: 30
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1f2937',
                    titleColor: '#fff',
                    bodyColor: '#e5e7eb'
                }
            },
            scales: {
                x: {
                    ticks: { color: '#374151', font: { weight: 'bold' } }
                },
                y: {
                    beginAtZero: true,
                    ticks: { color: '#374151' }
                }
            }
        }
    });
</script>

</body>
</html>

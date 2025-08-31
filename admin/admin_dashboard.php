<?php
session_start();
include '../db.php';

// Ensure only Admins can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch total number of students
$totalStudentsQuery = "SELECT COUNT(*) AS total FROM students";
$totalStudentsResult = $conn->query($totalStudentsQuery);
$totalStudents = $totalStudentsResult->fetch_assoc()['total'];


// Fetch total number of exam questions
$totalQuestionsQuery = "SELECT COUNT(*) AS total FROM questions";
$totalQuestionsResult = $conn->query($totalQuestionsQuery);
$totalQuestions = $totalQuestionsResult->fetch_assoc()['total'];
?>
<?php
// Fetch latest 5 notifications
$sql = "SELECT message, created_at 
        FROM notifications 
        WHERE created_at >= NOW() - INTERVAL 1 DAY 
        ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<h3>🔔 Recent Notifications (Last 24 hours)</h3>
<ul>
<?php while ($row = $result->fetch_assoc()): ?>
    <li>
        <?= htmlspecialchars($row['message']) ?> — 
        <small><?= $row['created_at'] ?></small>
    </li>
<?php endwhile; ?>
</ul>


<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/admin_dashboard.css">
</head>
<body>
<h2> <?php echo "Welcome " . ($_SESSION['role'] ?? 'User') . ", " . ($_SESSION['name'] ?? 'Guest'); ?></h2>

    <nav>
    <ul>
        <li><a href="manage_students.php">Manage Students</a></li>
        <li><a href="manage_questions.php">Manage Exam Questions</a></li>
        <li><a href="change_password.php">Change Password</a></li>
        <li><a href="admin_analytics.php">📊 Analytics Dashboard</a></li>
        <li><a href="upload_student.php">📤 Bulk Upload Students</a></li>
        <li><a href="manage_exam.php">📅 Manage Exams</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>


    <div class="dashboard-stats">
        <h3>Total Students: <?php echo $totalStudents; ?></h3>
        <h3>Total Exam Questions: <?php echo $totalQuestions; ?></h3>
    </div>
    <div style="margin: 30px auto; width: 80%; background: white; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); padding: 20px;">
    <h3 style="text-align: center; color: #333;">📊 Student Distribution by Department</h3>
    <canvas id="deptChart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
fetch('fetch_department_stats.php')
  .then(response => response.json())
  .then(data => {
    new Chart(document.getElementById('deptChart').getContext('2d'), {
      type: 'bar',
      data: {
        labels: data.departments,
        datasets: [{
          label: 'No. of Students',
          data: data.counts,
          backgroundColor: '#4f46e5'
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: { beginAtZero: true }
        }
      }
    });
  });
</script>

</body>
</html>

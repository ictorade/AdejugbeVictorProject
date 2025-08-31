<?php
session_start();
include '../db.php';

// Ensure only Super Admins can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super_admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch total number of admins
$totalAdminsQuery = "SELECT COUNT(*) AS total FROM admins";
$totalAdminsResult = $conn->query($totalAdminsQuery);
$totalAdmins = $totalAdminsResult->fetch_assoc()['total'];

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
    <title>Super Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/super_admin_dashboard.css">
</head>
<body>
    <h2> <?php echo "Welcome " . ($_SESSION['role'] ?? 'User') . ", " . ($_SESSION['name'] ?? 'Guest'); ?></h2>
    
    
    <nav>
    <ul>
        <li><a href="manage_admins.php">Manage Admins</a></li>
        <li><a href="../admin/manage_students.php">Manage Students</a></li>
        <li><a href="../admin/manage_questions.php">Manage Exam Questions</a></li>
        <li><a href="change_password.php">Change Password</a></li>
        <li><a href="../admin/admin_analytics.php">📊 Analytics Dashboard</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>


    <div class="dashboard-stats">
        <h3>Total Admins: <?php echo $totalAdmins; ?></h3>
        <h3>Total Students: <?php echo $totalStudents; ?></h3>
        <h3>Total Exam Questions: <?php echo $totalQuestions; ?></h3>
    </div>
</body>
</html>

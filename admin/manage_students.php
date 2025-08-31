<?php
session_start();
include '../db.php';

// Ensure only Admins & Super Admins can access
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'super_admin' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../login.php");
    exit();
}

// Search functionality
$searchQuery = "";
if (isset($_GET['search'])) {
    $searchQuery = $_GET['search'];
    $sql = "SELECT * FROM students WHERE name LIKE ? OR email LIKE ? OR department LIKE ?";
    $stmt = $conn->prepare($sql);
    $likeSearch = "%$searchQuery%";
    $stmt->bind_param("sss", $likeSearch, $likeSearch, $likeSearch);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM students";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
    <link rel="stylesheet" href="../assets/css/manage_students.css">
<head>
    <meta charset="UTF-8">
    <title>Manage Students</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <h2>Manage Students</h2>
    
    <nav>
        <ul>
            <li><a href="../admin/admin_dashboard.php">Back to Dashboard</a></li>
            <li><a href="register_student.php">Register New Student</a></li>
            <li><a href="export_students.php">Export Student Data</a></li>
        </ul>
    </nav>

    <form method="GET">
        <input type="text" name="search" placeholder="Search by name, email, or department" value="<?php echo htmlspecialchars($searchQuery); ?>">
        <button type="submit">Search</button>
    </form>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['department']; ?></td>
                <td>
                    <a href="edit_student.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                    <a href="delete_student.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>

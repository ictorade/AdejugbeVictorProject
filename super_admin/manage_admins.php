<?php
session_start();
include '../db.php';

// Ensure only Super Admin can access this page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super_admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch all admins
$sql = "SELECT id, name, email FROM admins";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Admins</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <h2>Manage Admins</h2>

    <nav>
        <ul>
            <li><a href="super_admin_dashboard.php">Back to Dashboard</a></li>
            <li><a href="admin_register.php">Register New Admin</a></li>
        </ul>
    </nav>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td>
                    <a href="delete_admin.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?');">
                        Delete
                    </a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>

<?php
session_start();
include '../db.php';

// Ensure only Admins & Super Admins can access
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'super_admin' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../login.php");
    exit();
}

// Get student details
if (isset($_GET['id'])) {
    $student_id = $_GET['id'];
    $sql = "SELECT * FROM students WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
}

// Update student details
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];

    $sql = "UPDATE students SET name = ?, email = ?, department = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $name, $email, $department, $student_id);

    if ($stmt->execute()) {
        header("Location: manage_students.php");
        exit();
    } else {
        echo "<p style='color: red;'>Error updating student!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="../assets/css/edit_student.css">
</head>
<body>

    <h2>✏️ Edit Student</h2>

    <form method="post">
        <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" placeholder="Full Name" required>
        <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" placeholder="Email Address" required>
        <input type="text" name="department" value="<?php echo htmlspecialchars($student['department']); ?>" placeholder="Department" required>
        <button type="submit">Update Student</button>
    </form>

</body>
</html>

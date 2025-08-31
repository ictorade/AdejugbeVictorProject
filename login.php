<?php
session_start();
session_regenerate_id(true);
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        die("Email and password required.");
    }

    $roles = [
        'students' => 'student/student_dashboard.php',
        'admins' => 'admin/admin_dashboard.php',
        'super_admins' => 'super_admin/super_admin_dashboard.php'
    ];

    foreach ($roles as $table => $redirect) {
        $sql = "SELECT id, name, password FROM $table WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = rtrim($table, 's'); // makes 'students' => 'student'
                $_SESSION['logged_in'] = true;
                header("Location: $redirect");
                exit();
            } else {
                die("Invalid password.");
            }
        }
    }

    die("User not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<div class="login-container">
    <div class="login-left">
        <img src="assets/images/rectem_logo.png" alt="Illustration">
    </div>
    <div class="login-right">
        <h2>Login</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <div class="forgot"><a href="#">Forgot Password?</a></div>
            <button type="submit">Log In</button>
        </form>
</div>

</body>
</html>

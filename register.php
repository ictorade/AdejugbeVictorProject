<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role']; // 'admin' or 'student'
    $department = isset($_POST['department']) ? $_POST['department'] : null;

    // Check if email already exists
    $checkEmail = "SELECT * FROM admins WHERE email = ? UNION SELECT * FROM students WHERE email = ?";
    $stmt = $conn->prepare($checkEmail);
    $stmt->bind_param("ss", $email, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "Email already registered"]);
        exit();
    }

    if ($role === "admin") {
        $sql = "INSERT INTO admins (name, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $email, $password);
    } else {
        $sql = "INSERT INTO students (name, email, password, department) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $email, $password, $department);
    }

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => ucfirst($role) . " registered successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error registering " . $role]);
    }
}
?>

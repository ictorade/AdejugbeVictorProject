<?php
include 'db.php';

$email = "superadmin@example.com"; // Change this if needed
$new_password = "superpassword"; // Set your desired password
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE super_admins SET password = ? WHERE email = ?");
$stmt->bind_param("ss", $hashed_password, $email);

if ($stmt->execute()) {
    echo "✅ Super Admin password updated!";
} else {
    echo "❌ Error updating password: " . $stmt->error;
}
?>

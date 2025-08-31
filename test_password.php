<?php
$entered_password = "superpassword"; // Change this if needed
$stored_hash = '$2y$10$VZ7fF1qK67IwB0fRpH2GAeuHLT5N2wmlF8sL9KQ9EoJrEXgR2aJ2G'; // Paste your DB hash here

if (password_verify($entered_password, $stored_hash)) {
    echo "✅ Password matches!";
} else {
    echo "❌ Password does NOT match!";
}
?>

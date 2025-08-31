<?php
session_start();
include '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $name = $_POST['name'];
    $name = $_POST['name']; // make sure this comes first
    $message = "A new student ($name) has registered.";
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $department = $_POST['department'];
    $subjects = $_POST['subjects'];

    // Ensure at least 1 subject is selected
    if (empty($subjects)) {
        die("Please select at least one subject.");
    }

    // Insert into database
    $sql = "INSERT INTO students (name, email, password, department, subjects) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $email, $password, $department, $subjects);

    if ($stmt->execute()) {
        echo "Student registered successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
    $message = "New student registered: " . $name;
    $stmt = $conn->prepare("INSERT INTO notifications (message) VALUES (?)");
    $stmt->bind_param("s", $message);
    $stmt->execute();

}
?>


<!DOCTYPE html>
<html lang="en">
    <link rel="stylesheet" href="../assets/css/register_student.css">
<head>
    <meta charset="UTF-8">
    <title>Register Student</title>
</head>
<body>
    <h2>Register a New Student</h2>
    <style>
    .subject-btn {
        padding: 10px;
        margin: 5px;
        border: 1px solid #333;
        background-color: white;
        cursor: pointer;
    }
    .selected {
        background-color: green;
        color: white;
    }
</style>

<form action="register_student.php" method="post">
    <label for="name">Full Name:</label>
    <input type="text" name="name" required><br>

    <label for="email">Email:</label>
    <input type="email" name="email" required><br>

    <label for="password">Password:</label>
    <input type="password" name="password" required><br>

    <label for="department">Department:</label>
    <select name="department" required>
        <option value="">Select Department</option>
        <option value="Science">Science</option>
        <option value="Arts">Arts</option>
        <option value="Commerce">Commerce</option>
    </select><br>

    <label>Select Subjects (Max 4):</label><br>
    
    <div id="subject-container">
        <button type="button" class="subject-btn" data-subject="English">English</button>
        <button type="button" class="subject-btn" data-subject="Mathematics">Mathematics</button>
        <button type="button" class="subject-btn" data-subject="Physics">Physics</button>
        <button type="button" class="subject-btn" data-subject="Chemistry">Chemistry</button>
        <button type="button" class="subject-btn" data-subject="Biology">Biology</button>
        <button type="button" class="subject-btn" data-subject="Government">Government</button>
        <button type="button" class="subject-btn" data-subject="Economics">Economics</button>
        <button type="button" class="subject-btn" data-subject="Literature">Literature</button>
    </div>

    <!-- Hidden input to store selected subjects -->
    <input type="hidden" name="subjects" id="selected-subjects" required>

    <button type="submit" name="register">Register</button>
</form>

<script>
    const subjectButtons = document.querySelectorAll('.subject-btn');
    const selectedSubjectsInput = document.getElementById('selected-subjects');
    let selectedSubjects = [];

    subjectButtons.forEach(button => {
        button.addEventListener('click', () => {
            const subject = button.getAttribute('data-subject');

            if (selectedSubjects.includes(subject)) {
                // Deselect subject
                selectedSubjects = selectedSubjects.filter(s => s !== subject);
                button.classList.remove('selected');
            } else {
                // Select subject (max 4)
                if (selectedSubjects.length < 4) {
                    selectedSubjects.push(subject);
                    button.classList.add('selected');
                } else {
                    alert("You can only select up to 4 subjects.");
                }
            }

            // Update hidden input
            selectedSubjectsInput.value = selectedSubjects.join(',');
        });
    });
</script>


    <br>
    <a href="manage_students.php">Back to Student Management</a>
</body>
</html>

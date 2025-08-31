<?php
session_start();
include '../db.php';

// Restrict to admins and super admins
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'super_admin'])) {
    header("Location: ../login.php");
    exit();
}

    $examList = $conn->query("SELECT id, title FROM exams");

// Handle submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject = $_POST['subject'];
    $question = $_POST['question'];
    $question_type = $_POST['question_type'];
    // Fetch available exams



    // Defaults
    $option_a = $option_b = $option_c = $option_d = $correct_option = $correct_answer_text = null;

    if ($question_type == 'mcq') {
        $option_a = $_POST['option_a'];
        $option_b = $_POST['option_b'];
        $option_c = $_POST['option_c'];
        $option_d = $_POST['option_d'];
        $correct_option = $_POST['correct_option'];
    } else if ($question_type == 'open') {
        $correct_answer_text = $_POST['correct_answer_text'];
    }

    $sql = "INSERT INTO questions 
            (subject, question, option_a, option_b, option_c, option_d, correct_option, correct_answer_text, question_type) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssss", $subject, $question, $option_a, $option_b, $option_c, $option_d, $correct_option, $correct_answer_text, $question_type);

    if ($stmt->execute()) {
        $success = "✅ Question added successfully!";
    } else {
        $error = "❌ Failed to add question.";
    }
}
?>

<!DOCTYPE html>
<html>
    <link rel="stylesheet" href="../assets/css/add_question.css">
<head>
    <title>Add Question</title>
    <script>
        function toggleFields() {
            var type = document.getElementById("question_type").value;
            document.getElementById("mcq_fields").style.display = (type === "mcq") ? "block" : "none";
            document.getElementById("open_fields").style.display = (type === "open") ? "block" : "none";
        }
    </script>
</head>
<body>
    <h2>Add a New Question</h2>

    <?php if (isset($success)) echo "<div class='success'>$success</div>"; ?>
    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>


    <form method="POST">
        <label>Subject:</label><br>
        <input type="text" name="subject" required><br><br>

        <label>Question:</label><br>
        <textarea name="question" required></textarea><br><br>

        <label>Question Type:</label><br>
        <select name="question_type" id="question_type" onchange="toggleFields()" required>
            <option value="mcq">Multiple Choice</option>
            <option value="open">Open Answer</option>
        </select><br><br>

        <label>Select Exam:</label>
        <select name="exam_id" required>
             <?php while ($exam = $examList->fetch_assoc()): ?>
                 <option value="<?= $exam['id'] ?>"><?= htmlspecialchars($exam['title']) ?></option>
             <?php endwhile; ?>
        </select>


        <div id="mcq_fields">
            <label>Option A:</label><br>
            <input type="text" name="option_a"><br><br>

            <label>Option B:</label><br>
            <input type="text" name="option_b"><br><br>

            <label>Option C:</label><br>
            <input type="text" name="option_c"><br><br>

            <label>Option D:</label><br>
            <input type="text" name="option_d"><br><br>

            <label>Correct Option:</label><br>
            <select name="correct_option">
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="C">C</option>
                <option value="D">D</option>
            </select><br><br>
        </div>

        <div id="open_fields" style="display:none;">
            <label>Correct Answer Text:</label><br>
            <textarea name="correct_answer_text"></textarea><br><br>
        </div>

        <button type="submit">Add Question</button>
    </form>

    <br><a href="manage_questions.php">← Back to Question List</a>

    <script>
        window.onload = toggleFields;
    </script>
</body>
</html>

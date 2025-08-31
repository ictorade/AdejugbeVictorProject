<!DOCTYPE html>
<html>
<head>
    <title>Create Exam</title>
    <link rel="stylesheet" href="../assets/css/create_exam.css">
</head>
<body>

<h2>📝 Create New Exam</h2>

<form method="POST" action="save_exam.php">
    <input type="text" name="title" placeholder="Exam Title" required>
    <input type="text" name="subject" placeholder="Subject" required>
    <input type="date" name="date" required>
    <input type="number" name="duration" placeholder="Duration (minutes)" required>
    <button type="submit">Create Exam</button>
</form>

</body>
</html>

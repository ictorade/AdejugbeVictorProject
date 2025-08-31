<!DOCTYPE html>
<html>

<head>
    <title>Bulk Student Upload</title>
    <link rel="stylesheet" href="../assets/css/upload_student.css">
</head>

<body>
    <h2>📥 Upload CSV to Register Students</h2>
    <form action="process_students_upload.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="csv_file" accept=".csv" required>
        <button type="submit">Upload Students</button>
    </form>
</body>

</html>
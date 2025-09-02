# 📘 Computer-Based Testing (CBT) System

A **web-based CBT system** built with **PHP & MySQL** that allows: -
Admins / Super Admins to manage students, exams, and questions. -
Lecturers/Admins to create exams and assign students. - Students to log
in, take assigned exams, and view results.

------------------------------------------------------------------------

## 🚀 Features

### 👨‍💻 Admin / Super Admin

-   Manage Students (Add, Bulk Upload via CSV, View, Delete).
-   Manage Exams (Create, Edit, Assign students).
-   Manage Questions (Add individually or bulk upload via CSV).
-   Analytics Dashboard:
    -   Pass/Fail Pie Chart
    -   Student ranking (leaderboard)
    -   Department distribution chart
-   Notifications for student registrations.

### 🎓 Student

-   Secure login with email & password.
-   View assigned exams.
-   Take exams with:
    -   One question at a time.
    -   Timer countdown.
    -   Auto-submit on tab switch.
    -   Answer flagging for review.
-   Review flagged questions before submission.
-   View result history.

------------------------------------------------------------------------

## 🛠️ Installation Guide

### Prerequisites

-   [XAMPP](https://www.apachefriends.org/) / WAMP / LAMP stack with
    **PHP \>= 8.0**
-   MySQL database
-   Git (optional, for cloning)

### Steps

1.  Clone or download this repository into your server root (e.g.,
    `htdocs` for XAMPP):

    ``` bash
    git clone https://github.com/your-username/cbt_exam.git
    ```

2.  Import the database:

    -   Create a database (e.g., `cbt_exam`).
    -   Import the SQL file from `/db/cbt_exam.sql` into your MySQL.

3.  Configure database connection in `db.php`:

    ``` php
    <?php
    $conn = new mysqli("localhost", "root", "", "cbt_exam");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    ?>
    ```

4.  Start Apache & MySQL from XAMPP/WAMP.

5.  Access the system:

    -   Open <http://localhost/cbt_exam/login.php>

------------------------------------------------------------------------

## 📂 Project Structure

    cbt_exam/
    │── admin/
    │   ├── admin_dashboard.php
    │   ├── manage_students.php
    │   ├── manage_exams.php
    │   ├── assign_exam.php
    │   ├── add_question.php
    │   ├── bulk_upload_questions.php
    │   └── ...
    │
    │── student/
    │   ├── student_dashboard.php
    │   ├── take_exam.php
    │   ├── exam_interface.php
    │   └── student_result_history.php
    │
    │── assets/css/   → Stylesheets (admin.css, student.css, etc.)
    │── db.php        → Database connection
    │── login.php     → Login page
    │── logout.php    → Logout script
    │── README.md     → Documentation

------------------------------------------------------------------------

## 📤 Bulk Upload CSV Formats

### Students Upload

    name,email,password,department
    John Doe,john@example.com,12345,Computer Science
    Jane Smith,jane@example.com,abcde,Mathematics

### Questions Upload

    exam_id,subject,question,option_a,option_b,option_c,option_d,correct_option
    1,Mathematics,What is 2+2?,2,3,4,5,C
    1,Mathematics,What is 3x3?,6,9,8,7,B
    2,English,Choose the correct spelling.,Definately,Definitely,Definetely,Definetly,B

------------------------------------------------------------------------

## 🧪 Testing

-   Register students via bulk CSV upload.
-   Create exams in the **Admin Dashboard**.
-   Upload questions to exams (manual or CSV).
-   Assign exams to students.
-   Log in as a student, take assigned exam, and check result history.
-   View analytics as Admin.

------------------------------------------------------------------------

## 🔐 Default Roles

-   **Admin/Super Admin** accounts must be inserted manually into the
    `admins` table (or via SQL).
-   **Students** get login credentials (email + password) from bulk
    upload.

------------------------------------------------------------------------

## 📊 Future Improvements

-   Mobile-friendly responsive UI.
-   AI-based proctoring (webcam monitoring).
-   Export results to Excel/PDF from dashboard.
-   Notification system via email.

------------------------------------------------------------------------

## 👨‍🏫 Author

**Your Name**\
[GitHub Profile](https://github.com/your-username)

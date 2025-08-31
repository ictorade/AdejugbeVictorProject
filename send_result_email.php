<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';

function sendResultEmail($toEmail, $studentName, $score, $total) {
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'victadejugbe@gmail.com'; // Your Gmail
        $mail->Password   = 'diyn qpev zknx rrzq'; // Paste the 16-character App Password here
        $mail->SMTPSecure = 'ssl';
        $mail->Port       = 465;
        
        // Recipients
        $mail->setFrom('your-email@gmail.com', 'CBT Exam System');
        $mail->addAddress($toEmail, $studentName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Your Exam Result';
        $mail->Body    = "Dear $studentName,<br><br>Your score is <strong>$score / $total</strong>.<br>Thanks for taking the exam.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}

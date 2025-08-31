<?php
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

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
    $mail->setFrom('victadejugbe@gmail.com', 'CBT Exam Portal');
    $mail->addAddress('jojed53352@exitings.com', 'Victor'); // test by sending it to yourself

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Test Email from CBT System';
    $mail->Body    = '<h2>This is a test</h2><p>PHPMailer with Gmail SMTP works!</p>';

    $mail->send();
    echo '✅ Email sent successfully!';
} catch (Exception $e) {
    echo "❌ Email could not be sent. Error: {$mail->ErrorInfo}";
}

<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';

session_start();

// DB
$conn = new mysqli("localhost", "root", "", "exam_management_system");

$student_id = $_SESSION['student_id'];
$file = $_GET['file'];

// student email
$res = $conn->query("SELECT email, name FROM students WHERE id=$student_id");
$data = $res->fetch_assoc();

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    // 🔐 YOUR EMAIL DETAILS
    $mail->Username = 'truptimore209@gmail.com';
    $mail->Password = 'ltjw nqpp sqkw rjkc';

    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('truptimore209@gmail.com', 'Exam Cell');
    $mail->addAddress($data['email'], $data['name']);

    $mail->addAttachment($file);

    $mail->isHTML(true);
    $mail->Subject = 'Your Hall Ticket';
    $mail->Body = "
        Hello {$data['name']},<br><br>
        Please find your hall ticket attached.<br><br>
        Best of luck!
    ";

    $mail->send();
    echo "✅ Hall Ticket Sent Successfully";
} catch (Exception $e) {
    echo "❌ Mail Error: " . $mail->ErrorInfo;
}
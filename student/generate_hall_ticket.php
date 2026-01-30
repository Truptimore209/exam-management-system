<?php
// Error display on
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['roll_no'])){
 die("Roll number not provided");
}
$roll_no = $_GET['roll_no'];
    

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "exam_management";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Include TCPDF
require_once('../tcpdf/tcpdf.php');

// Include PHPMailer
require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';
require '../phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Get roll_no from URL
if (!isset($_GET['roll_no'])) {
    die("Roll number not provided.");
}

$roll_no = intval($_GET['roll_no']);

// Fetch student details
$sql = "SELECT * FROM students WHERE id='$roll_no' AND approved = 1";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Student not approved or roll number invalid.");
}

$student = $result->fetch_assoc();

// Generate PDF
$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 12);
$html = "<h2>Hall Ticket</h2>";
$html .= "<p><b>Roll No:</b> " . $student['id'] . "</p>";
$html .= "<p><b>Name:</b> " . $student['name'] . "</p>";
$html .= "<p><b>Email:</b> " . $student['email'] . "</p>";
$pdf->writeHTML($html, true, false, true, false, '');
$pdf_file = '../tcpdf/reult/' . $student['id'] . '_hall_ticket.pdf';
$pdf->Output($pdf_file, 'F'); // Save PDF on server

// Send email
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com'; 
    $mail->SMTPAuth   = true;
    $mail->Username   = 'your_email@gmail.com'; // Your Gmail
    $mail->Password   = 'your_app_password';    // Gmail App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('your_email@gmail.com', 'Exam Admin');
    $mail->addAddress($student['email'], $student['name']);
    $mail->addAttachment($pdf_file); 

    $mail->isHTML(true);
    $mail->Subject = 'Your Hall Ticket';
    $mail->Body    = "Dear " . $student['name'] . ",<br><br>Your hall ticket is attached.<br><br>Regards,<br>Exam Admin";

    $mail->send();
    echo "Hall ticket generated and emailed successfully!";
} catch (Exception $e) {
    echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

$conn->close();
?>
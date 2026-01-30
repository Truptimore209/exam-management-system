<?php
require_once('../config/db.php');
require_once('../vendor/autoload.php');

use PHPMailer\PHPMailer\PHPMailer;
use Dompdf\Dompdf;

$id = intval($_GET['id']);

$conn->query("UPDATE students SET approved = 1 WHERE id = $id");

$res = $conn->query("SELECT * FROM students WHERE id = $id");
$s = $res->fetch_assoc();

/* ---- PDF ---- */
$html = "
<h2>Hall Ticket</h2>
<p>Roll No: {$s['id']}</p>
<p>Name: {$s['name']}</p>
<p>Email: {$s['email']}</p>
";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->render();
$pdf = $dompdf->output();

/* ---- EMAIL ---- */
$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'truptimore209@gmail.com';
$mail->Password = 'ltjw nqpp sqkw rjkc';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('truptimore209@gmail.com', 'Exam Cell');
$mail->addAddress($s['email']);
$mail->Subject = "Hall Ticket Approved";
$mail->Body = "Dear {$s['name']},\nYour hall ticket is approved.";
$mail->addStringAttachment($pdf, 'HallTicket.pdf');

$mail->send();

echo "Approved & Email Sent";
?>
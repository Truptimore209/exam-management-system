<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch student details
$student_query = mysqli_query($conn, "SELECT * FROM students WHERE id='$student_id'");
$student = mysqli_fetch_assoc($student_query);

// Fetch exams student has registered (optional: all exams)
$exam_query = mysqli_query($conn, "SELECT * FROM exams");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hall Ticket</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f6f9; padding:20px;}
        .ticket-container { max-width:600px; margin:auto; background:white; padding:20px; border-radius:10px; box-shadow:0 4px 15px rgba(38, 194, 38, 0.1);}
        h2{text-align:center; margin-bottom:20px; color:#0f172a;}
        p{font-size:16px; margin:8px 0;}
        .exam-table { width:100%; border-collapse: collapse; margin-top:20px;}
        .exam-table th, .exam-table td { border:1px solid #ddd; padding:10px; text-align:center;}
        .exam-table th { background:#0f172a; color:white;}
        .download-btn { display:block; width:150px; margin:20px auto; text-align:center; background:#0f172a; color:white; padding:10px; border-radius:5px; text-decoration:none;}
        .download-btn:hover{background:#1e293b;}
    </style>
</head>
<body>
<div class="ticket-container">
    <h2>Hall Ticket</h2>
    <p><b>Student Name:</b> <?= htmlspecialchars($student['name']); ?></p>
    <p><b>Student Email:</b> <?= htmlspecialchars($student['email']); ?></p>
    <p><b>Student ID:</b> <?= $student['id']; ?></p>

    <table class="exam-table">
        <tr>
            <th>Exam Name</th>
            <th>Total Marks</th>
            <th>Exam Date</th>
        </tr>
        <?php while($exam = mysqli_fetch_assoc($exam_query)) { ?>
        <tr>
            <td><?= htmlspecialchars($exam['exam_name']); ?></td>
            <td><?= htmlspecialchars($exam['total_marks']); ?></td>
            <td><?= htmlspecialchars($exam['exam_date']); ?></td>
        </tr>
        <?php } ?>
    </table>

    <!-- Optional: Print/Download -->
    <a href="#" onclick="window.print();" class="download-btn">Print / Download</a>
</div>
</body>
</html>
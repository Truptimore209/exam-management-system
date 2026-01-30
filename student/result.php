<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$exam_id = $_GET['exam_id'];

$total = 0;
$correct = 0;

$q = mysqli_query($conn, "
    SELECT q.correct_option, sa.selected_option
    FROM questions q
    JOIN student_answers sa ON q.id = sa.question_id
    WHERE sa.student_id='$student_id' AND sa.exam_id='$exam_id'
");

while($row = mysqli_fetch_assoc($q)){
    $total++;
    if($row['correct_option'] == $row['selected_option']){
        $correct++;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f6f9; padding:20px;}
        .container { max-width:500px; margin:auto; background:white; padding:20px; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.1);}
        h2{text-align:center; margin-bottom:20px;}
        p{font-size:16px; margin:10px 0;}
    </style>
</head>
<body>
<div class="container">
    <h2>Exam Result</h2>
    <p>Total Questions: <?= $total ?></p>
    <p>Correct Answers: <?= $correct ?></p>
    <p>Marks: <?= $correct ?> / <?= $total ?></p>
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>
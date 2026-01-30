<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['exam_id'])) {
    die("Exam ID missing");
}

$exam_id = $_GET['exam_id'];

$q = mysqli_query($conn,
    "SELECT * FROM questions WHERE exam_id='$exam_id'"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Take Exam</title>

<style>
body{
    font-family: Arial;
    background:#f4f6f9;
}
.container{
    max-width:800px;
    margin:40px auto;
    background:white;
    padding:20px;
    border-radius:8px;
}
.question-box{
    margin-bottom:25px;
}
button{
    background:#2ecc71;
    color:white;
    padding:12px 25px;
    border:none;
    border-radius:5px;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="container">
<h2>Take Exam</h2>

<form method="post" action="submit_exam.php?exam_id=<?= $exam_id ?>">

<?php
$i = 1;
while($row = mysqli_fetch_assoc($q)){
?>

<div class="question-box">
    <h4><?= $i ?>) <?= $row['question'] ?></h4>

    <label>
        <input type="radio" name="answer[<?= $row['id'] ?>]" value="1">
        <?= $row['option1'] ?>
    </label><br>

    <label>
        <input type="radio" name="answer[<?= $row['id'] ?>]" value="2">
        <?= $row['option2'] ?>
    </label><br>

    <label>
        <input type="radio" name="answer[<?= $row['id'] ?>]" value="3">
        <?= $row['option3'] ?>
    </label><br>

    <label>
        <input type="radio" name="answer[<?= $row['id'] ?>]" value="4">
        <?= $row['option4'] ?>
    </label>
</div>

<?php
$i++;
}
?>

<button type="submit">Submit Exam</button>

</form>
</div>

</body>
</html>
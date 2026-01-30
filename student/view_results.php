<?php
session_start();
$conn = mysqli_connect("localhost","root","","exam_management_system");

$student_id = $_SESSION['student_id'];

$q = "SELECT * FROM results WHERE student_id='$student_id' ORDER BY id DESC";
$res = mysqli_query($conn,$q);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Result</title>
<style>
body{
    font-family: Arial;
    background:#f4f6f9;
}
.box{
    width:60%;
    margin:50px auto;
    background:#fff;
    padding:20px;
    box-shadow:0 0 10px #ccc;
}
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:10px;
    border:1px solid #ccc;
    text-align:center;
}
th{
    background:#2ecc71;
    color:#fff;
}
</style>
</head>
<body>

<div class="box">
<h2>My Exam Result</h2>

<table>
<tr>
    <th>Exam ID</th>
    <th>Score</th>
    <th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>
<tr>
    <td><?= $row['exam_id'] ?></td>
    <td><?= $row['score'] ?></td>
    <td><?= $row['submitted_at'] ?></td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>
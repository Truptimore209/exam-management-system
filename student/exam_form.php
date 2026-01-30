<?php
session_start();
include "../includes/db.php";

$student=$_SESSION['student'];
$exam=$_GET['id'];

mysqli_query($conn,"INSERT INTO forms VALUES(NULL,'$student','$exam','Pending')");
echo "Exam Form Submitted Successfully";
?>
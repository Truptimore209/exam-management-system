<?php
include __DIR__ . '../includes/db.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM exams WHERE id=$id");

header("Location: view_exam.php");
exit();
<?php
session_start();
include '../includes/db.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM questions WHERE id='$id'");

header("Location: view_question.php");
<?php

$conn = mysqli_connect("localhost","root", "","exam_management_system",3306);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
<?php
session_start();
include '../includes/db.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Form submission
if(isset($_POST['add_exam'])){
    $name = $_POST['exam_name'];
    $total = $_POST['total_marks'];
    $date = $_POST['exam_date'];

    mysqli_query($conn,"INSERT INTO exams (exam_name,total_marks,exam_date) VALUES ('$name','$total','$date')");
    $msg = "Exam Added Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Exam</title>
    <style>
        /* Body & Container */
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f4f7;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 500px;
            margin: 50px auto;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        /* Heading */
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        /* Form Inputs */
        input[type="text"],
        input[type="number"],
        input[type="date"],
        button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            font-size: 16px;
        }

        /* Button */
        button {
            background-color: #4CAF50;
            color: #fff;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background-color: #45a049;
        }

        /* Success Message */
        .msg {
            color: green;
            text-align: center;
            font-weight: bold;
            margin-bottom: 15px;
        }

        /* Back Button */
        a.back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
        }
        a.back:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

<div class="container">
    <h2>Add Exam</h2>
    <?php if(isset($msg)) echo "<p class='msg'>$msg</p>"; ?>

    <form method="POST">
        <input type="text" name="exam_name" placeholder="Exam Name" required>
        <input type="number" name="total_marks" placeholder="Total Marks" required>
        <input type="date" name="exam_date" required>
        <button type="submit" name="add_exam">Add Exam</button>
    </form>

    <a href="dashboard.php" class="back">Back to Dashboard</a>
</div>

</body>
</html>
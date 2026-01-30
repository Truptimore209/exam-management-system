<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f4f7;
            margin: 0;
            padding: 0;
        }
        .dashboard-container {
            max-width: 1000px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .dashboard-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .dashboard-buttons a {
            display: block;
            text-decoration: none;
            background-color: #4CAF50;
            color: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            font-weight: bold;
            font-size: 16px;
            transition: 0.3s;
        }
        .dashboard-buttons a:hover {
            background-color: #45a049;
        }
        .logout-button {
            background-color: #f44336;
        }
        .logout-button:hover {
            background-color: #d73727;
        }
    </style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

<div class="dashboard-container">
    <h2>Welcome Admin, <?php echo htmlspecialchars($admin_name); ?>!</h2>

    <div class="dashboard-buttons">
        <a href="add_exam.php">Add Exam</a>
        <a href="view_exam.php">View Exams</a>
        <a href="add_question.php">Add Question</a>
        <a href="view_question.php">View Question</a>
        <a href="add_student.php">Add Student</a>
        <a href="view_student.php">View Students</a>
        <a href="view_results.php">View Results</a>
        <a href="logout.php" class="logout-button">Logout</a>
    </div>
</div>

</body>
</html>
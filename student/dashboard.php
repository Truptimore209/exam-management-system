<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_name = $_SESSION['student_name'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f4f7;
            margin: 0;
            padding: 0;
        }
        .dashboard-container {
            max-width: 900px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .dashboard-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        .dashboard-buttons a {
            text-decoration: none;
            background-color: #4CAF50;
            color: #fff;
            padding: 15px 25px;
            border-radius: 8px;
            font-weight: bold;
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
<?php include '../includes/student_navbar.php' ?>
<div class="dashboard-container">
    <h2>Welcome, <?php echo htmlspecialchars($student_name); ?>!</h2>

    <div class="dashboard-buttons">
        <a href="exam_list.php">View Exams</a>
        <a href="view_results.php">View Result</a>
        <a href="hall_ticket.php">Download Hall Ticket</a>
        <a href="logout.php" class="logout-button">Logout</a>
    </div>
</div>

</body>
</html>
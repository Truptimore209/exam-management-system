<?php
session_start();
include '../includes/db.php';
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$result = mysqli_query($conn,"SELECT * FROM exams ORDER BY exam_date ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Exams</title>
    <style>
        /* Body & Container */
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f4f7;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 900px;
            margin: 50px auto;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #4CAF50;
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Take Exam Button */
        a.take {
            display: inline-block;
            padding: 8px 15px;
            background-color: #4CAF50;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        a.take:hover {
            background-color: #45a049;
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
<?php include '../includes/student_navbar.php' ?>
<div class="container">
<h2>Available Exams</h2>
<table>
<tr>
<th>Exam Name</th>
<th>Total Marks</th>
<th>Exam Date</th>
<th>Action</th>
</tr>

<?php while($exam = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo htmlspecialchars($exam['exam_name']); ?></td>
    <td><?php echo $exam['total_marks']; ?></td>
    <td><?php echo $exam['exam_date']; ?></td>
    <td>
        <a class="take" href="take_exam.php?exam_id=<?php echo $exam['id']; ?>">Take Exam</a>
    </td>
</tr>
<?php } ?>
</table>

<a href="dashboard.php" class="back">Back to Dashboard</a>
</div>

</body>
</html>
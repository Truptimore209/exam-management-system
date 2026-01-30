<?php
session_start();
include '../includes/db.php';

// Admin login check
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Results</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f4f7;
            margin: 0;
            padding: 0;
        }
        .container {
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        table th, table td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }
        table th {
            background-color: #4CAF50;
            color: #fff;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .back-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            text-decoration: none;
            background-color: #4CAF50;
            color: #fff;
            border-radius: 8px;
            transition: 0.3s;
        }
        .back-button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

<div class="container">
    <h2>All Students Exam Results</h2>

    <table>
        <tr>
            <th>Student Name</th>
            <th>Exam Name</th>
            <th>Total Questions</th>
            <th>Correct Answers</th>
            <th>Marks</th>
            <th>Percentage</th>
            <th>Status</th>
        </tr>

        <?php
        // Fetch all students + exams + answers
        $results = mysqli_query($conn,
            "SELECT s.name AS student_name, e.exam_name, e.total_marks, sa.student_id, sa.exam_id
             FROM students s
             JOIN student_answers sa ON s.id = sa.student_id
             JOIN exams e ON sa.exam_id = e.id
             GROUP BY sa.student_id, sa.exam_id"
        );

        while ($row = mysqli_fetch_assoc($results)) {
            $student_id = $row['student_id'];
            $exam_id = $row['exam_id'];

            // Count total questions
            $total_q = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT COUNT(*) AS total FROM questions WHERE exam_id='$exam_id'"
            ))['total'];

            // Count correct answers
            $correct_q = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT COUNT(*) AS correct
                 FROM questions q
                 JOIN student_answers sa ON q.id = sa.question_id
                 WHERE sa.student_id='$student_id' AND sa.exam_id='$exam_id'
                 AND q.correct_option = sa.selected_option"
            ))['correct'];

            $percentage = ($total_q > 0) ? round(($correct_q / $total_q) * 100, 2) : 0;
            $status = ($percentage >= 40) ? "Pass" : "Fail";
        ?>
        <tr>
            <td><?php echo htmlspecialchars($row['student_name']); ?></td>
            <td><?php echo htmlspecialchars($row['exam_name']); ?></td>
            <td><?php echo $total_q; ?></td>
            <td><?php echo $correct_q; ?></td>
            <td><?php echo $correct_q; ?> / <?php echo $total_q; ?></td>
            <td><?php echo $percentage; ?>%</td>
            <td><?php echo $status; ?></td>
        </tr>
        <?php } ?>
    </table>

    <a href="dashboard.php" class="back-button">Back to Dashboard</a>
</div>

</body>
</html>
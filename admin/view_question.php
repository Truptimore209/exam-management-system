<?php
// db connection
$conn = mysqli_connect("localhost", "root", "", "exam_management_system");
if (!$conn) {
    die("Database Connection Failed");
}

// fetch questions
$query = "SELECT * FROM questions";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Questions</title>

    <!-- CSS -->
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        /* Navbar */
        .navbar {
            background: #2c3e50;
            padding: 15px 30px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            margin: 0;
            font-size: 22px;
        }

        .navbar a {
            color: #fff;
            text-decoration: none;
            margin-left: 20px;
            font-size: 15px;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        /* Container */
        .container {
            padding: 25px;
        }

        h3 {
            margin-bottom: 15px;
            color: #333;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        th {
            background: #27ae60;
            color: #fff;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f1f1f1;
        }

        /* Buttons */
        .btn {
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            margin-right: 5px;
        }

        .btn-edit {
            background: #3498db;
            color: #fff;
        }

        .btn-delete {
            background: #e74c3c;
            color: #fff;
        }

        .btn-edit:hover {
            background: #2980b9;
        }

        .btn-delete:hover {
            background: #c0392b;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<div class="navbar">
    <h2>Exam Management System</h2>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="add_question.php">Add Question</a>
        <a href="view_question.php">View Questions</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- Content -->
<div class="container">
    <h3>All Questions</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Question</th>
            <th>Option 1</th>
            <th>Option 2</th>
            <th>Option 3</th>
            <th>Option 4</th>
            <th>Correct</th>
            <th>Action</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['question']); ?></td>
            <td><?php echo htmlspecialchars($row['option1']); ?></td>
            <td><?php echo htmlspecialchars($row['option2']); ?></td>
            <td><?php echo htmlspecialchars($row['option3']); ?></td>
            <td><?php echo htmlspecialchars($row['option4']); ?></td>
            <td><?php echo strtoupper($row['correct_option']); ?></td>
            <td>
                <a class="btn btn-edit" href="edit_question.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a class="btn btn-delete" href="delete_question.php?id=<?php echo $row['id']; ?>"
                   onclick="return confirm('Are you sure?');">Delete</a>
            </td>
        </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='8'>No Questions Found</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
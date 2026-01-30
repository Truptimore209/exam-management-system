<?php
session_start();
include '../includes/db.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Delete exam
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM exams WHERE id='$id'");
    header("Location: view_exams.php");
    exit();
}

$result = mysqli_query($conn,"SELECT * FROM exams ORDER BY exam_date ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Exams</title>
<style>
body{font-family: Arial;background:#f2f4f7;margin:0;padding:0;}
.container{max-width:900px;margin:50px auto;background:#fff;padding:40px;border-radius:12px;box-shadow:0 5px 20px rgba(0,0,0,0.1);}
h2{text-align:center;color:#333;}
table{width:100%;border-collapse:collapse;margin-top:30px;}
th,td{border:1px solid #ccc;padding:12px;text-align:center;}
th{background:#4CAF50;color:#fff;}
tr:nth-child(even){background:#f9f9f9;}
a.action{padding:6px 12px;border-radius:6px;text-decoration:none;color:#fff;}
a.edit{background:#2196F3;}
a.edit:hover{background:#1976D2;}
a.delete{background:#f44336;}
a.delete:hover{background:#d73727;}
a.back{display:inline-block;margin-top:20px;padding:10px 20px;background:#4CAF50;color:#fff;border-radius:8px;text-decoration:none;}
a.back:hover{background:#45a049;}
</style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>
<div class="container">
<h2>Manage Exams</h2>
<table>
<tr>
<th>Exam Name</th>
<th>Total Marks</th>
<th>Exam Date</th>
<th>Actions</th>
</tr>
<?php while($exam=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo htmlspecialchars($exam['exam_name']); ?></td>
<td><?php echo $exam['total_marks']; ?></td>
<td><?php echo $exam['exam_date']; ?></td>
<td>
<a class="action edit" href="edit_exam.php?id=<?php echo $exam['id']; ?>">Edit</a>
<a class="action delete" href="view_exams.php?delete=<?php echo $exam['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
</td>
</tr>
<?php } ?>
</table>
<a href="dashboard.php" class="back">Back to Dashboard</a>
</div>
</body>
</html>
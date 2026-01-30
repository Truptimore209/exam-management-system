<?php
session_start();
include '../includes/db.php';
if (!isset($_SESSION['admin_id'])) header("Location: login.php");

$students = mysqli_query($conn,"SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Students</title>
<style>
body{font-family: Arial;background:#f2f4f7;}
.container{max-width:900px;margin:50px auto;background:#fff;padding:30px;border-radius:10px;box-shadow:0 5px 20px rgba(0,0,0,0.1);}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{border:1px solid #ccc;padding:12px;text-align:center;}
th{background:#4CAF50;color:#fff;}
tr:nth-child(even){background:#f9f9f9;}
a.back{display:inline-block;margin-top:15px;padding:10px 20px;background:#4CAF50;color:#fff;border-radius:8px;text-decoration:none;}
a.back:hover{background:#45a049;}
</style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>
    
<div class="container">
<h2>All Students</h2>
<table>
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Phone</th>
</tr>
<?php while($row=mysqli_fetch_assoc($students)){ ?>
<tr>
<td><?php echo $row['id'];?></td>
<td><?php echo htmlspecialchars($row['name']);?></td>
<td><?php echo htmlspecialchars($row['email']);?></td>
<td><?php echo htmlspecialchars($row['phone']);?></td>
</tr>
<?php } ?>
</table>
<a href="dashboard.php" class="back">Back to Dashboard</a>
</div>
</body>
</html>
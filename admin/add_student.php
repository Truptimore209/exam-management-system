<?php
session_start();
include '../includes/db.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Form submission
if(isset($_POST['add_student'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'],PASSWORD_DEFAULT);
    $phone = $_POST['phone'];

    mysqli_query($conn,"INSERT INTO students (name,email,password,phone) VALUES ('$name','$email','$password','$phone')");
    $msg = "Student Added Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<style>
body{font-family: Arial;background:#f2f4f7;}
.container{max-width:500px;margin:50px auto;background:#fff;padding:30px;border-radius:10px;box-shadow:0 5px 20px rgba(0,0,0,0.1);}
input,button{width:100%;padding:12px;margin:8px 0;border-radius:8px;border:1px solid #ccc;}
button{background:#4CAF50;color:#fff;font-weight:bold;border:none;cursor:pointer;}
button:hover{background:#45a049;}
.msg{color:green;}
a.back{display:inline-block;margin-top:15px;padding:10px 20px;background:#4CAF50;color:#fff;border-radius:8px;text-decoration:none;}
a.back:hover{background:#45a049;}
</style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>
    
<div class="container">
<h2>Add Student</h2>
<?php if(isset($msg)) echo "<p class='msg'>$msg</p>"; ?>
<form method="POST">
<input type="text" name="name" placeholder="Student Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<input type="text" name="phone" placeholder="Phone" required>
<button type="submit" name="add_student">Add Student</button>
</form>
<a href="dashboard.php" class="back">Back to Dashboard</a>
</div>
</body>
</html>
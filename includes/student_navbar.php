<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Navbar</title>
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, Helvetica, sans-serif;
}
body{
    background:#f4f6f9;
}
.navbar{
    background:#0f172a;
    padding:12px 20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.logo{
    color:#fff;
    font-size:20px;
    font-weight:bold;
}
.navbar ul{
    list-style:none;
    display:flex;
    gap:20px;
}
.navbar ul li a{
    color:#fff;
    text-decoration:none;
    font-size:14px;
    padding:6px 10px;
    border-radius:4px;
}
.navbar ul li a:hover{
    background:#1e293b;
}
.right{
    display:flex;
    align-items:center;
    gap:15px;
}
.student-name{
    color:#e5e7eb;
    font-size:14px;
}
.logout{
    background:#ef4444;
    color:#fff;
    padding:6px 12px;
    border-radius:4px;
    text-decoration:none;
    font-size:14px;
}
.logout:hover{
    background:#dc2626;
}
</style>
</head>
<body>

<div class="navbar">
    <div class="logo">Exam Management System</div>

    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="exam_list.php">My Exams</a></li>
        <li><a href="view_results.php">My Results</a></li>
        <li><a href="hall_ticket.php">Hall Ticket</a></li>
    </ul>

    <div class="right">
        <div class="student-name">
            <?php echo $_SESSION['student_name'] ?? 'Student'; ?>
        </div>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

</body>
</html>
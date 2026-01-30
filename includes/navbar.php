<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Navbar</title>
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
    background:#1e293b;
    padding:12px 20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.navbar .logo{
    color:#fff;
    font-size:20px;
    font-weight:bold;
}
.navbar ul{
    list-style:none;
    display:flex;
    gap:20px;
}
.navbar ul li{
    position:relative;
}
.navbar ul li a{
    color:#fff;
    text-decoration:none;
    font-size:14px;
    padding:6px 10px;
    border-radius:4px;
}
.navbar ul li a:hover{
    background:#334155;
}
.dropdown{
    display:none;
    position:absolute;
    top:35px;
    left:0;
    background:#334155;
    min-width:160px;
    border-radius:5px;
    overflow:hidden;
}
.dropdown a{
    display:block;
    padding:10px;
}
.navbar ul li:hover .dropdown{
    display:block;
}
.right{
    display:flex;
    align-items:center;
    gap:15px;
}
.admin-name{
    color:#fff;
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

        <li>
            <a href="#">Exams</a>
            <div class="dropdown">
                <a href="add_exam.php">Add Exam</a>
                <a href="view_exam.php">View Exams</a>
            </div>
        </li>

        <li>
            <a href="#">Questions</a>
            <div class="dropdown">
                <a href="add_question.php">Add Question</a>
                <a href="view_question.php">View Questions</a>
            </div>
        </li>

        <li>
            <a href="#">Students</a>
            <div class="dropdown">
                <a href="add_student.php">Add Student</a>
                <a href="view_student.php">View Students</a>
            </div>
        </li>

        <li><a href="view_results.php">Results</a></li>
    </ul>

    <div class="right">
        <div class="admin-name">Admin</div>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

</body>
</html>
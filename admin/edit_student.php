<?php
session_start();
include '../includes/db.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    exit('Student ID not found');
}

$id = $_GET['id'];
$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id=$id"));

if (isset($_POST['update_student'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    mysqli_query($conn, "UPDATE students SET name='$name', email='$email', phone='$phone' WHERE id=$id");
    header("Location: view_student.php");
    exit();
}
?>
<?php include '../includes/navbar.php'; ?>

<h2>Edit Student</h2>
<form method="post">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo $student['name']; ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo $student['email']; ?>" required><br><br>

    <label>Phone:</label><br>
    <input type="text" name="phone" value="<?php echo $student['phone']; ?>"><br><br>

    <button type="submit" name="update_student">Update</button>
</form>
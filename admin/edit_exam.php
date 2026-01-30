<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

if (!isset($_GET['id'])) {
    echo "Exam ID not found";
    exit();
}

$id = $_GET['id'];

/* Fetch exam data */
$result = mysqli_query($conn, "SELECT * FROM exams WHERE id = $id");
$exam = mysqli_fetch_assoc($result);

if (!$exam) {
    echo "Exam not found";
    exit();
}

/* Update exam */
if (isset($_POST['update_exam'])) {
    $exam_name = $_POST['exam_name'];
    $total_marks = $_POST['total_marks'];
    $exam_date = $_POST['exam_date'];

    mysqli_query(
        $conn,
        "UPDATE exams 
         SET exam_name='$exam_name', total_marks='$total_marks', exam_date='$exam_date'
         WHERE id=$id"
    );

    header("Location: view_exam.php");
    exit();
}
?>

<h2>Edit Exam</h2>

<form method="post">
    <label>Exam Name</label><br>
    <input type="text" name="exam_name" value="<?php echo $exam['exam_name']; ?>" required><br><br>

    <label>Total Marks</label><br>
    <input type="number" name="total_marks" value="<?php echo $exam['total_marks']; ?>" required><br><br>

    <label>Exam Date</label><br>
    <input type="date" name="exam_date" value="<?php echo $exam['exam_date']; ?>" required><br><br>

    <button type="submit" name="update_exam">Update Exam</button>
</form>
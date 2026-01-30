<?php
session_start();
include '../includes/db.php';

$exams = mysqli_query($conn, "SELECT * FROM exams");
?>

<h2>Available Exams</h2>

<?php while ($row = mysqli_fetch_assoc($exams)) { ?>
    <div style="border:1px solid #ccc; padding:10px; margin:10px">
        <h3><?= $row['exam_name']; ?></h3>
        <p>Date: <?= $row['exam_date']; ?></p>
        <a href="take_exam.php?exam_id=<?= $row['id']; ?>">Start Exam</a>
    </div>
<?php } ?>
<?php
include "../includes/db.php";

if(isset($_GET['approve'])){
    $id=$_GET['approve'];
    mysqli_query($conn,"UPDATE forms SET status='Approved' WHERE id=$id");
}

if(isset($_GET['reject'])){
    $id=$_GET['reject'];
    mysqli_query($conn,"UPDATE forms SET status='Rejected' WHERE id=$id");
}
?>

<h2>Exam Forms</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Form ID</th>
    <th>Student ID</th>
    <th>Exam ID</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
$q=mysqli_query($conn,"SELECT * FROM forms");
while($row=mysqli_fetch_assoc($q)){
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['student_id'] ?></td>
<td><?= $row['exam_id'] ?></td>
<td><?= $row['status'] ?></td>
<td>
    <a href="?approve=<?= $row['id'] ?>">Approve</a> |
    <a href="?reject=<?= $row['id'] ?>">Reject</a>
</td>
</tr>
<?php } ?>
</table>
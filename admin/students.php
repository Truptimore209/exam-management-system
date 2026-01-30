<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['name'] ?></td>
    <td><?= $row['roll_no'] ?></td>
    <td>
        <?php if($row['approved'] == 0){ ?>
            <a href="approve_student.php?id=<?= $row['id'] ?>"
               onclick="return confirm('Approve student?')">
               Approve
            </a>
        <?php } else { ?>
            ✅ Approved
        <?php } ?>
    </td>
</tr>
<?php } ?>
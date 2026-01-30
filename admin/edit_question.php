<?php
include('../includes/db.php');

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM questions WHERE id='$id'");
$row = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {

    $question = $_POST['question'];
    $option1 = $_POST['option1'];
    $option2 = $_POST['option2'];
    $option3 = $_POST['option3'];
    $option4 = $_POST['option4'];
    $correct_option = $_POST['correct_option'];

    $update = "UPDATE questions SET 
        question='$question',
        option1='$option1',
        option2='$option2',
        option3='$option3',
        option4='$option4',
        correct_option='$correct_option'
        WHERE id='$id'";

    mysqli_query($conn, $update);
    header("Location: view_question.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Question</title>

<style>
body{
    font-family: Arial;
    background:#f4f6f9;
}
.container{
    width:500px;
    margin:40px auto;
    background:#fff;
    padding:20px;
    border-radius:8px;
}
input, textarea, select{
    width:100%;
    padding:10px;
    margin:8px 0;
}
button{
    width:100%;
    padding:10px;
    background:#28a745;
    color:#fff;
    border:none;
}
</style>
</head>

<body>
<?php include '../includes/navbar.php'; ?>

<div class="container">
<h2>Edit Question</h2>

<form method="POST">
    <textarea name="question_text"><?php echo $row['question']; ?></textarea>

    <input type="text" name="option1" value="<?php echo $row['option1']; ?>">
    <input type="text" name="option2" value="<?php echo $row['option2']; ?>">
    <input type="text" name="option3" value="<?php echo $row['option3']; ?>">
    <input type="text" name="option4" value="<?php echo $row['option4']; ?>">

    <select name="correct_option">
        <option value="<?php echo $row['correct_option']; ?>">
            <?php echo $row['correct_option']; ?>
        </option>
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
    </select>

    <button name="update">Update Question</button>
</form>
</div>
</body>
</html>
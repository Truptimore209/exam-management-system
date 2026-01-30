<?php
include("../includes/db.php");

$msg = "";

if(isset($_POST['submit'])){

    $exam_id = $_POST['exam_id'];
    $question = $_POST['question'];

    $opt1 = $_POST['option1'];
    $opt2 = $_POST['option2'];
    $opt3 = $_POST['option3'];
    $opt4 = $_POST['option4'];

    $correct = $_POST['correct_option'];

    $query = "INSERT INTO questions 
        (exam_id, question, option1, option2, option3, option4, correct_option)
        VALUES 
        ('$exam_id','$question','$opt1','$opt2','$opt3','$opt4','$correct')";

    if(mysqli_query($conn,$query)){
        $msg = "✅ Question Added Successfully!";
    } else {
        $msg = "❌ Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Question</title>
<style>
body{
    background:#f4f6fb;
    font-family:Arial;
}
.box{
    width:420px;
    background:white;
    padding:25px;
    margin:80px auto;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}
input,textarea,select{
    width:100%;
    padding:10px;
    margin:8px 0;
}
button{
    background:#4CAF50;
    color:white;
    padding:12px;
    border:none;
    width:100%;
    font-size:16px;
}
.msg{
    text-align:center;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="box">

<h2>Add Question</h2>

<?php if($msg!=""){ ?>
<p class="msg"><?php echo $msg; ?></p>
<?php } ?>

<form method="POST">

<input type="number" name="exam_id" placeholder="Exam ID" required>

<textarea name="question" placeholder="Enter Question" required></textarea>

<input type="text" name="option1" placeholder="Option 1" required>
<input type="text" name="option2" placeholder="Option 2" required>
<input type="text" name="option3" placeholder="Option 3" required>
<input type="text" name="option4" placeholder="Option 4" required>

<select name="correct_option" required>
<option value="">-- Select Correct Option --</option>
<option value="1">Option 1</option>
<option value="2">Option 2</option>
<option value="3">Option 3</option>
<option value="4">Option 4</option>
</select>

<button type="submit" name="submit">Add Question</button>

</form>

</div>

</body>
</html>
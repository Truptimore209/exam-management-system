<?php
session_start();

$conn = mysqli_connect("localhost","root","","exam_management_system");

$student_id = $_SESSION['student_id'];

if(!isset($_GET['exam_id'])){
    die("Exam ID missing");
}

$exam_id = $_GET['exam_id'];

if(!isset($_POST['answer'])){
    die("No answers submitted");
}

$answers = $_POST['answer'];

$score = 0;

foreach($answers as $qid => $ans){

    $qq = mysqli_query($conn,
        "SELECT correct_option 
         FROM questions 
         WHERE id='$qid'"
    );

    $row = mysqli_fetch_assoc($qq);

    if($row['correct_option'] == $ans){
        $score++;
    }
}

// check previous attempt
$check = mysqli_query($conn,
    "SELECT id FROM results 
     WHERE student_id='$student_id'
     AND exam_id='$exam_id'"
);

if(mysqli_num_rows($check) > 0){

    mysqli_query($conn,
        "UPDATE results 
         SET score='$score'
         WHERE student_id='$student_id'
         AND exam_id='$exam_id'"
    );

}else{

    mysqli_query($conn,
        "INSERT INTO results(student_id,exam_id,score)
         VALUES('$student_id','$exam_id','$score')"
    );
}

header("Location: view_results.php");
exit();
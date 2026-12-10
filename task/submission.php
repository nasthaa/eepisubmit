<?php
    include "../connection.php";

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){
        $task_id = $_POST['task_id'];
        $score = $_POST['score'];

        $task_id = mysqli_real_escape_string($con, $task_id);
        $score = mysqli_real_escape_string($con, $score);

        $query = "UPDATE submit SET score = '$score' WHERE task_id = '$task_id'";
        $result = mysqli_query($con, $query);

        if($result){
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit;
        }else{
            echo "Gagal mengupdate nilai: " . mysqli_error($con);
        }
    }
?>

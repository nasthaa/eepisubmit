<?php
    include "../connection.php";

    if(isset($_GET['id_matkul'])){
        $id_matkul  = $_GET['id_matkul'];
        $sql        = "DELETE FROM study WHERE id_matkul = '$id_matkul'";

        session_start();
        if(mysqli_query($con, $sql)){
            $_SESSION['success'] = "Study Program has been successfully deleted!";
        }else{
            echo "<div class='alert alert-danger' role='alert'>
                Failed to delete Study Program!
            </div>";
        }

        header("Location: index.php");
        exit;
    }else{
        header("Location: index.php");
        exit;
    }
?>
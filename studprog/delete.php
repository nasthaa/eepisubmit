<?php
    include "../connection.php";

    if(isset($_GET['id_prodi'])){
        $id_prodi = $_GET['id_prodi'];

        $sql = "DELETE FROM prodi WHERE id_prodi = '$id_prodi'";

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
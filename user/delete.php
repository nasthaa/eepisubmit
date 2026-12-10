<?php
    session_start();

    include "../connection.php";

    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }

    if(isset($_GET['id']) && is_numeric($_GET['id'])){
        $id = mysqli_real_escape_string($con, $_GET['id']);
        $current_user_id = $_SESSION['user_id'];

        if($id == $current_user_id){
            $_SESSION['error'] = "Anda tidak dapat menghapus akun sendiri!";
            header("Location: index.php");
            exit;
        }

        $check = mysqli_query($con, "SELECT id FROM user WHERE id = '$id'");
        
        if(mysqli_num_rows($check) > 0){
            $query = mysqli_query($con, "SELECT image FROM user WHERE id = '$id'");
            $data = mysqli_fetch_assoc($query);
            
            if(!empty($data['image']) && file_exists('../uploads/'.$data['image'])){
                unlink('../uploads/'.$data['image']);
            }

            $sql = "DELETE FROM user WHERE id = '$id'";
            
            if(mysqli_query($con, $sql)){
                $_SESSION['success'] = "User berhasil dihapus!";
            }else{
                $_SESSION['error'] = "Gagal menghapus user: " . mysqli_error($con);
            }
        }else{
            $_SESSION['error'] = "User tidak ditemukan!";
        }
    }else{
        $_SESSION['error'] = "ID User tidak valid!";
    }

    header("Location: index.php");
    exit;
?>
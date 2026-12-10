<?php
    session_start();
    include '../connection.php';

    if(!isset($_SESSION['user_id'])){
        die("Anda harus login terlebih dahulu.");
    }

    $created_by = $_SESSION['user_id'];
    $assignment_id = $_POST['task_id'];
    $note = mysqli_real_escape_string($con, $_POST['note']);
    $created_date = date('Y-m-d H:i:s');

    $query = mysqli_query($con, "SELECT deadline FROM assignments WHERE id = $assignment_id");
    $data = mysqli_fetch_assoc($query);

    if(!$data){
        die("Tugas tidak ditemukan.");
    }

    $deadline = $data['deadline'];
    $is_late = (strtotime($created_date) > strtotime($deadline)) ? 1 : 0;

    $targetDir = "../uploads/";
    $fileName = basename($_FILES["assignmentFile"]["name"]);
    $targetFilePath = $targetDir . time() . "_" . $fileName;
    $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

    $allowedTypes = array('jpg', 'png', 'pdf', 'doc', 'docx');
    if(!in_array(strtolower($fileType), $allowedTypes)){
        die("Format file tidak diizinkan.");
    }

    if($_FILES["assignmentFile"]["size"] > 5 * 1024 * 1024){
        die("Ukuran file terlalu besar. Maksimum 5MB.");
    }

    if(move_uploaded_file($_FILES["assignmentFile"]["tmp_name"], $targetFilePath)){
        $query = "INSERT INTO submit(created_by, id, file_path, note, created_date)
                VALUES($created_by, $assignment_id, '$targetFilePath', '$note', '$created_date')";

        if(mysqli_query($con, $query)){
            $_SESSION['message'] = $is_late 
                ? "<div class='alert alert-warning'><i class='bi bi-clock-history me-1'></i> Tugas berhasil dikumpulkan, tetapi terlambat.</div>"
                : "<div class='alert alert-success'><i class='bi bi-check-circle me-1'></i> Tugas berhasil dikumpulkan tepat waktu.</div>";
        }else{
            $_SESSION['message'] = "<div class='alert alert-danger'>Gagal menyimpan ke database: " . mysqli_error($con) . "</div>";
        }
    }else{
        $_SESSION['message'] = "<div class='alert alert-danger'>Gagal mengunggah file.</div>";
    }

    header("Location: preview.php?id=$assignment_id");
    exit;
?>

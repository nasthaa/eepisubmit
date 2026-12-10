<?php
    session_start();

    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }

    include "../connection.php";

    if(!isset($_GET['id'])){
        die("Parameter tidak valid.");
    }


    $id = mysqli_real_escape_string($con, $_GET['id']);

    $sql = "SELECT file_path FROM assignments WHERE id = '$id'";
    $result = mysqli_query($con, $sql);

    if($result && mysqli_num_rows($result) > 0){
        $data = mysqli_fetch_assoc($result);
        $file_name = $data['file_path'];

        $file_path = realpath(__DIR__ . '/../uploads/' . $file_name);
        $uploads_dir = realpath(__DIR__ . '/../uploads/');
        if(strpos($file_path, $uploads_dir) !== 0){
            die("Akses file tidak diizinkan.");
        }

        if(file_exists($file_path)){
            $file_extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
            $content_types = [
                'pdf'  => 'application/pdf',
                'doc'  => 'application/msword',
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'xls'  => 'application/vnd.ms-excel',
                'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'ppt'  => 'application/vnd.ms-powerpoint',
                'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'jpg'  => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png'  => 'image/png',
                'gif'  => 'image/gif',
                'zip'  => 'application/zip',
                'rar'  => 'application/x-rar-compressed',
                'txt'  => 'text/plain'
            ];

            $content_type = $content_types[$file_extension] ?? 'application/octet-stream';
            $safe_file_name = basename($file_path); // Hindari path traversal

            header('Content-Description: File Transfer');
            header('Content-Type: ' . $content_type);
            header('Content-Disposition: attachment; filename="' . $safe_file_name . '"');
            header('Content-Length: ' . filesize($file_path));
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');

            ob_clean();
            flush();
            readfile($file_path);
            exit;
        }else{
            error_log("File tidak ditemukan: " . $file_path);
            die("File tidak ditemukan di server.");
        }

    }else{
        die("Data tidak ditemukan di database.");
    }
?>

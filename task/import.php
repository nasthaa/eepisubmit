<?php
session_start();
include "../connection.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['task_id'])){
    die("Invalid request");
}

$task_id = mysqli_real_escape_string($con, $_GET['task_id']);
$sql = "SELECT file_path FROM submit WHERE task_id = '$task_id'";
$result = mysqli_query($con, $sql);

if(mysqli_num_rows($result) == 0){
    die("Submission not found");
}

$data = mysqli_fetch_assoc($result);
$file_path = '../uploads/' . $data['file_path'];

if(file_exists($file_path)){
    // Dapatkan nama file asli
    $file_name = basename($file_path);
    
    // Set header untuk memaksa download
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="'.$file_name.'"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file_path));
    
    // Baca file dan output ke browser
    readfile($file_path);
    exit;
} else {
    die("File not found on server");
}
?>
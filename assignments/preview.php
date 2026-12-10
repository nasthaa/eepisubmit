<?php
    session_start();

    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }

    include "../connection.php";

    if(!isset($_GET['id'])){
        header("Location: index.php");
        exit();
    }

    $id = mysqli_real_escape_string($con, $_GET['id']);
    $sql = "SELECT * FROM assignments WHERE id = '$id'";
    $result = mysqli_query($con, $sql);

    if(!$result || mysqli_num_rows($result) == 0){
        echo "<div class='container py-5'><div class='alert alert-danger'>Data tidak ditemukan.</div></div>";
        exit;
    }

    $data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Assignments | EEPISubmit</title>
        
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="Mantis is made using Bootstrap 5 design framework. Download the free admin template & use it for your project.">
        <meta name="keywords" content="Mantis, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template">
        <meta name="author" content="CodedThemes">

        <link rel="icon" href="../assets/images/favicon.png" type="image/x-icon"> 
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../assets/fonts/tabler-icons.min.css" >
        <link rel="stylesheet" href="../assets/fonts/feather.css" >
        <link rel="stylesheet" href="../assets/fonts/fontawesome.css" >
        <link rel="stylesheet" href="../assets/fonts/material.css" >
        <link rel="stylesheet" href="../assets/css/style.css" id="main-style-link" >
        <link rel="stylesheet" href="../assets/css/style-preset.css" >

        <style>
            .assignment-header{
                border-bottom: 1px solid #eee;
                padding-bottom: 15px;
                margin-bottom: 15px;
            }.student-info{
                background-color: #f8f9fa;
                padding: 15px;
                border-radius: 5px;
                margin-bottom: 20px;
            }.attachment-item{
                transition: all 0.2s ease;
                border: 1px solid #dee2e6;
            }.attachment-item:hover{
                background-color: #f8f9fa !important;
                border-color: #ced4da;
                box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            }.attachment-icon{
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 40px;
                height: 40px;
                background-color: white;
                border-radius: 8px;
                box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            }.btn-download{
                transition: all 0.2s ease;
            }.attachment-item a{
                color: #212529;
                transition: color 0.2s;
            }
       </style>
    </head>
    <body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
        <?php 
            include '../components.php'; 
        ?>

        <div class="pc-container">
            <div class="pc-content">
                <div class="page-header">
                    <div class="page-block">
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <div class="page-header-title">
                                    <h5 class="m-b-10">Assignments</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                                    <li class="breadcrumb-item"><a href="javascript: void(0)">Pages</a></li>
                                    <li class="breadcrumb-item"><a href="index.php">Assignments</a></li>
                                    <li class="breadcrumb-item" aria-current="page">Preview</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row pt-0">
                    <div class="col-lg-8 col-md-12">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-md-flex align-items-center">
                                    <div>
                                        <h4 class="card-title">Assignments</h4>
                                        <p class="card-subtitle">
                                            Electronic Engineering Polytechnic Institute of Surabaya
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="assignment-header mt-4">
                                    <h2><?= htmlspecialchars($data['title']) ?></h2>
                                </div>

                                <div class="assignment-description mb-4">
                                    <p class="mb-1"><strong>Deskripsi:</strong></p>
                                    <p><?= nl2br(htmlspecialchars($data['description'])) ?></p>
                                </div>
                                
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Batas Waktu:</strong></p>
                                        <p>
                                            <?php
                                            setlocale(LC_TIME, 'id_ID.utf8');
                                            echo strftime('%A, %d %B %Y - %H:%M', strtotime($data['deadline']));
                                            ?>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Status:</strong></p>
                                        <p>
                                            <?php
                                            $now = time();
                                            $deadline = strtotime($data['deadline']);
                                            if($now > $deadline){
                                                echo '<span class="badge bg-danger">Terlambat</span>';
                                            }else{
                                                echo '<span class="badge bg-success">Aktif</span>';
                                            }
                                            ?>
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="attachments">
                                    <p class="mb-2"><strong>Lampiran Materi:</strong></p>
                                    <?php
                                        if(!empty($data['file_path'])){
                                            $file_path = htmlspecialchars($data['file_path']);
                                            $file_name = basename($file_path);
                                            $file_ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));

                                            $icon_classes = [
                                                'pdf'  => 'bi-file-earmark-pdf text-danger',
                                                'doc'  => 'bi-file-earmark-word text-primary',
                                                'docx' => 'bi-file-earmark-word text-primary',
                                                'xls'  => 'bi-file-earmark-excel text-success',
                                                'xlsx' => 'bi-file-earmark-excel text-success',
                                                'ppt'  => 'bi-file-earmark-ppt text-warning',
                                                'pptx' => 'bi-file-earmark-ppt text-warning',
                                                'jpg'  => 'bi-file-image text-info',
                                                'jpeg' => 'bi-file-image text-info',
                                                'png'  => 'bi-file-image text-info',
                                                'gif'  => 'bi-file-image text-info',
                                                'zip'  => 'bi-file-zip text-secondary',
                                                'rar'  => 'bi-file-zip text-secondary',
                                                'txt'  => 'bi-file-earmark-text text-dark',
                                            ];
                                            
                                            $icon_class = $icon_classes[$file_ext] ?? 'bi-file-earmark text-secondary';
                                            
                                            echo '<div class="attachment-item d-flex align-items-center justify-content-between mb-2 p-3 bg-light rounded col-md-6">
                                                    <div class="d-flex align-items-center flex-grow-1">
                                                        <span class="attachment-icon me-3">
                                                            <i class="bi '.$icon_class.'" style="font-size: 1.5rem;"></i>
                                                        </span>
                                                        <div class="text-truncate">
                                                            <div class="fw-bold text-truncate">'.$file_name.'</div>
                                                            <small class="text-muted">'.strtoupper($file_ext).'</small>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <a href="download.php?id='.$data['id'].'" class="btn btn-sm btn-dark text-light">
                                                            <i class="bi bi-download me-1"></i> Download
                                                        </a>
                                                    </div>
                                                </div>';
                                        }else{
                                            echo '<p class="text-muted">Tidak ada lampiran materi</p>';
                                        }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-12">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-md-flex align-items-center">
                                    <div>
                                        <h4 class="card-title mb-4">Your Task</h4>
                                    </div>
                                </div>
                                <?php
                                    include "../connection.php";

                                    if(!isset($_SESSION['user_id'])){
                                        die('Anda harus login untuk mengakses halaman ini');
                                    }

                                    try{
                                        if(!isset($con)){
                                            throw new Exception("Koneksi database tidak tersedia");
                                        }

                                        $user_id = $_SESSION['user_id'];
                                        
                                        $query_user = "SELECT `name`, `index`, `level`, `major`, `class` FROM user WHERE id = ?";
                                        $stmt_user = $con->prepare($query_user);
                                        
                                        if(!$stmt_user){
                                            throw new Exception("Error preparing statement: " . $con->error);
                                        }
                                        
                                        $stmt_user->bind_param("i", $user_id);
                                        $stmt_user->execute();
                                        $result_user = $stmt_user->get_result();
                                        $user_data = $result_user->fetch_assoc();
                                        
                                        $stmt_user->close();
                                    }catch (Exception $e){
                                        die("Error: " . $e->getMessage());
                                    }
                                ?>
                                <div class="student-info mb-4">
                                    <div class="mb-3">
                                        <p class="mb-1"><strong>Nama:</strong></p>
                                        <p><?= htmlspecialchars($user_data['name'] ?? 'N/A') ?></p>
                                    </div>
                                    <div class="mb-3">
                                        <p class="mb-1"><strong>Kelas:</strong></p>
                                        <p>
                                            <?= htmlspecialchars($user_data['level'] ?? 'N/A') ?> 
                                            <?= htmlspecialchars($user_data['major'] ?? 'N/A') ?> 
                                            <?= htmlspecialchars($user_data['class'] ?? 'N/A') ?>
                                        </p>
                                    </div>
                                    <div class="mb-3">
                                        <p class="mb-1"><strong>NRP:</strong></p>
                                        <p><?= htmlspecialchars($user_data['index'] ?? 'N/A') ?></p>
                                    </div>
                                </div>

                                <div class="submitted-attachments">
                                    <p><strong>File Tugas Anda:</strong></p>
                                </div>

                                <?php 
                                    if(isset($_SESSION['message'])){
                                        echo $_SESSION['message'];
                                        unset($_SESSION['message']);
                                    }
                                ?>
                                <?php
                                    include '../connection.php';
                                    $user_id = $_SESSION['user_id'];
                                    $task_id = $data['id'];
                                    
                                    $query = mysqli_query($con, "SELECT * FROM submit WHERE created_by = $user_id AND id = $task_id");

                                    if(mysqli_num_rows($query) > 0){
                                        $submit = mysqli_fetch_assoc($query);
                                        date_default_timezone_set('Asia/Jakarta');
                                        ?>
                                        <div class="alert alert-success">
                                            <h6 class="mb-2"><i class="bi bi-check-circle-fill me-1"></i> Tugas Sudah Dikirim</h6>
                                            <p class="mb-1"><strong>Catatan:</strong><br><?= htmlspecialchars($submit['note']) ?></p>
                                            <p class="mb-1"><strong>File:</strong> 
                                                <br><a href="<?= htmlspecialchars($submit['file_path']) ?>" target="_blank">Lihat File</a>
                                            </p>
                                            <p class="mb-1"><strong>Nilai:</strong><br>
                                                <?= isset($submit['score']) ? htmlspecialchars($submit['score']) : 'Belum dinilai' ?>
                                            </p>
                                            <p class="mb-0"><small class="text-muted"><i class="bi bi-clock me-1"></i> Dikirim: <?= date('d/m/Y H:i', strtotime($submit['created_date'])) ?> WIB</small></p>
                                        </div>
                                        <?php
                                    }else{
                                    ?>
                                    <div class="alert alert-warning mb-4">
                                        <i class="bi bi-exclamation-circle me-1"></i> Anda belum mengumpulkan tugas ini.
                                    </div>

                                    <div class="upload-form">
                                        <form action="submit.php" method="post" enctype="multipart/form-data">
                                            <input type="hidden" name="task_id" value="<?= htmlspecialchars($data['id']) ?>">
                                            
                                            <div class="mb-3 row">
                                                <label for="note" class="col-sm-12 col-form-label">Catatan</label>
                                                <div class="col-sm-12">
                                                    <textarea class="form-control" id="note" name="note" rows="4"></textarea>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="assignmentFile" class="form-label">Unggah File Tugas</label>
                                                <input class="form-control form-control-sm" type="file" id="assignmentFile" name="assignmentFile" required>
                                                <div class="form-text">Format: JPG, PNG, PDF, DOC/DOCX (Maks. 5MB)</div>
                                            </div>
                                            
                                            <div class="d-grid gap-2">
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <i class="bi bi-cloud-upload me-1"></i> Unggah Tugas
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <footer class="pc-footer">
            <div class="footer-wrapper container-fluid">
                <div class="row">
                    <div class="col-sm my-1">
                        <p class="m-0">EEPISubmit - Copyright © <a href="https://codedthemes.com/">Codedthemes</a>.</p>
                    </div>
                </div>
            </div>
        </footer>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
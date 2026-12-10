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

    $tugas_id = mysqli_real_escape_string($con, $_GET['id']);
    $sql = "SELECT * FROM assignments WHERE id = '$tugas_id'";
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
        <title>Task | EEPISubmit</title>
        
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="Mantis is made using Bootstrap 5 design framework. Download the free admin template & use it for your project.">
        <meta name="keywords" content="Mantis, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template">
        <meta name="author" content="CodedThemes">

        <link rel="icon" href="../assets/images/favicon.png" type="image/x-icon"> 
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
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
            }footer.pc-footer {
                margin-top: auto;
                padding-top: 0;
                padding: 15 0;
                width: 100%;
                margin-left: 0;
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
                                    <h5 class="m-b-10">Task</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                                    <li class="breadcrumb-item"><a href="javascript: void(0)">Pages</a></li>
                                    <li class="breadcrumb-item"><a href="index.php">Task</a></li>
                                    <li class="breadcrumb-item" aria-current="page">Preview</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-md-flex align-items-center">
                                <div>
                                    <h4 class="card-title">Task</h4>
                                    <p class="card-subtitle">
                                        Electronic Engineering Polytechnic Institute of Surabaya
                                    </p>
                                </div>
                            </div>
                            
                            <div class="assignment-header mt-5">
                                <h1>
                                    <?= htmlspecialchars($data['title']) ?>
                                </h1>
                            </div>

                            <div class="assignment-description mb-4">
                                <p>
                                    <strong>Deskripsi :</strong>
                                    <br>
                                    <?= htmlspecialchars($data['description']) ?>
                                </p>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-6">
                                    <p>
                                        <strong>Batas Waktu :</strong>
                                        <br>
                                        <?php
                                            setlocale(LC_TIME, 'id_ID.utf8');
                                            echo strftime('%A, %d %B %Y - %H:%M', strtotime($data['deadline']));
                                        ?>
                                    </p>
                                </div>
                            </div>
                            <div class="attachments mb-4">
                                <p>
                                    <strong>Lampiran :</strong>
                                    <br>
                                    <?php
                                        if (!empty($data['file_path'])){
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

                                            
                                            $default_icon = 'bi-file-earmark text-secondary';
                                            $icon_class = $icon_classes[$file_ext] ?? $default_icon;
                                            
                                            $file_size = 0;
                                            $file_full_path = '../uploads/' . $file_path;
                                            if (file_exists($file_full_path)){
                                                $file_size = filesize($file_full_path);
                                                $file_size = formatFileSize($file_size);
                                            }
                                            
                                            echo '<div class="attachment-item d-flex align-items-center justify-content-between mb-2 p-3 bg-light rounded col-md-4">
                                                    <div class="d-flex align-items-center">
                                                        <span class="attachment-icon me-3">
                                                            <i class="bi '.$icon_class.'" style="font-size: 1.5rem;"></i>
                                                        </span>
                                                        <div>
                                                            <div class="fw-bold">'.$file_name.'</div>
                                                            <small class="text-muted">'.strtoupper($file_ext).' • '.$file_size.'</small>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <a href="download.php?id='.$data['id'].'" class="btn btn-sm btn-dark text-light">
                                                            <i class="bi bi-download me-1"></i> Download
                                                        </a>
                                                    </div>
                                                </div>';
                                        }else
                                            echo '<p class="text-muted">Tidak ada lampiran</p>';
                                        
                                        function formatFileSize($bytes){
                                            if ($bytes >= 1073741824){
                                                $bytes = number_format($bytes / 1073741824, 2) . ' GB';
                                            }elseif ($bytes >= 1048576){
                                                $bytes = number_format($bytes / 1048576, 2) . ' MB';
                                            }elseif ($bytes >= 1024){
                                                $bytes = number_format($bytes / 1024, 2) . ' KB';
                                            }elseif ($bytes > 1){
                                                $bytes = $bytes . ' bytes';
                                            }elseif ($bytes == 1){
                                                $bytes = $bytes . ' byte';
                                            }else{
                                                $bytes = '0 bytes';
                                            }
                                            return $bytes;
                                        }
                                    ?>
                                </p>
                            </div>
                            <div class="col-12 mt-5">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Submissions</h5>
                                    </div>
                                    <div class="card-body">
                                        <?php
                                            $submission_sql = "SELECT s.*, u.name as user_name FROM submit s JOIN user u ON s.created_by = u.id WHERE s.id = {$tugas_id}";
                                            $submission_result = mysqli_query($con, $submission_sql);
                                            
                                            if(mysqli_num_rows($submission_result) > 0) {
                                        ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Student Name</th>
                                                    <th>Notes</th>
                                                    <th>Attachment</th>
                                                    <th>Score</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $counter = 1;
                                                    while($submission = mysqli_fetch_assoc($submission_result)){
                                                        $task_id = $submission['id'];
                                                        $current_score = $submission['score'] ?? '';
                                                    ?>
                                                    <tr>
                                                        <td><?= $counter++ ?></td>
                                                        <td><?= htmlspecialchars($submission['user_name']) ?></td>
                                                        <td><?= !empty($submission['notes']) ? htmlspecialchars($submission['notes']) : '<span class="text-muted">No notes</span>' ?></td>
                                                        <td>
                                                            <?php
                                                                if (!empty($submission['file_path'])) {
                                                                    // Ambil hanya nama file-nya saja
                                                                    $sub_file_name = basename($submission['file_path']);
                                                                    $sub_file_ext = strtolower(pathinfo($sub_file_name, PATHINFO_EXTENSION));
                                                                    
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

                                                                    $default_icon = 'bi-file-earmark text-secondary';
                                                                    $icon_class = $icon_classes[$sub_file_ext] ?? $default_icon;

                                                                    // Pastikan tidak ada karakter aneh dalam nama file
                                                                    $safe_file_name = htmlspecialchars($sub_file_name);
                                                                    $safe_url = '../assignments/uploads/' . rawurlencode($sub_file_name);

                                                                    echo '<a href="' . $safe_url . '" download class="btn btn-sm btn-outline-dark">
                                                                            <i class="bi ' . $icon_class . ' me-1"></i> ' . $safe_file_name . '
                                                                        </a>';
                                                                } else {
                                                                    echo '<span class="text-muted">No file</span>';
                                                                }
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <form method="post" action="submission.php" class="d-flex">
                                                                <input type="hidden" name="task_id" value="<?= $submission['task_id'] ?>">
                                                                <input type="number" name="score" class="form-control form-control-sm" min="0" max="100" step="0.01" value="<?= $submission['score'] ?? '' ?>" placeholder="Score" required>
                                                        </td>
                                                        <td>
                                                            <button type="submit" class="btn btn-sm btn-primary ms-2">
                                                                <i class="bi bi-send-fill"></i> Submit
                                                            </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php } else { ?>
                                        <div class="alert alert-info">No submissions yet.</div>
                                    <?php } ?>
                                </div>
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
        <script src="../assets/js/plugins/apexcharts.min.js"></script>
        <script src="../assets/js/pages/dashboard-default.js"></script>
        <script src="../assets/js/plugins/popper.min.js"></script>
        <script src="../assets/js/plugins/simplebar.min.js"></script>
        <script src="../assets/js/plugins/bootstrap.min.js"></script>
        <script src="../assets/js/fonts/custom-font.js"></script>
        <script src="../assets/js/pcoded.js"></script>
        <script src="../assets/js/plugins/feather.min.js"></script>

        <script>layout_change('light');</script>
        <script>change_box_container('false');</script>
        <script>layout_rtl_change('false');</script>
        <script>preset_change("preset-1");</script>
        <script>font_change("Public-Sans");</script>
    </body>
</html>
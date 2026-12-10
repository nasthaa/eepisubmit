<?php
    session_start();

    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }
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
        <link rel="stylesheet" href="../assets/fonts/tabler-icons.min.css" >
        <link rel="stylesheet" href="../assets/fonts/feather.css" >
        <link rel="stylesheet" href="../assets/fonts/fontawesome.css" >
        <link rel="stylesheet" href="../assets/fonts/material.css" >
        <link rel="stylesheet" href="../assets/css/style.css" id="main-style-link" >
        <link rel="stylesheet" href="../assets/css/style-preset.css" >
        <style>
            .task{
                margin-bottom: 5px;
                padding: 15px;
                border: 1px solid #ddd;
                border-radius: 5px;
                background-color: #f9f9f9;
            }.task-title{
                font-weight: bold;
                font-size: 1.75em;
                color: #2c3e50;
                margin-bottom: 10px;
            }.deadline{
                color: #e74c3c;
                font-weight: bold;
            }hr{
                border: 0;
                height: 1px;
                background: #ddd;
                margin: 20px 0;
            }.tasks-wrapper{
                display: flex;
                flex-wrap: wrap;
                gap: 20px;
            }.task{
                flex: 1 1 calc(50% - 20px);
                box-sizing: border-box;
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
                                    <li class="breadcrumb-item" aria-current="page">Assignments</li>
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
                                    <h4 class="card-title">Assignments</h4>
                                    <p class="card-subtitle">
                                        Electronic Engineering Polytechnic Institute of Surabaya
                                    </p>
                                </div>
                            </div>
                            <div class="tasks-wrapper mt-4">
                                <?php
                                    include "../connection.php";

                                    $keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($con, $_GET['keyword']) : '';
                                    $sql = "SELECT * FROM assignments";
                                    
                                    if (!empty($keyword)) {
                                        $sql .= " WHERE 
                                        title           LIKE '%$keyword%' OR
                                        description     LIKE '%$keyword%' OR
                                        deadline        LIKE '%$keyword%'";
                                        }
                                    
                                    $sql .= " ORDER BY deadline DESC";
                                        
                                    $yield = mysqli_query($con, $sql);
                                    $no = 0;

                                    while($data = mysqli_fetch_array($yield)){
                                    ?>
                                    <div class="task">
                                        <div class="task-title"><?= htmlspecialchars($data['title']) ?></div>
                                        <p><?= htmlspecialchars($data['description']) ?></p>
                                        <p class="deadline"><td class="px-0">
                                            <?php
                                                setlocale(LC_TIME, 'id_ID.utf8');
                                                echo strftime('%A, %d %B %Y - %H:%M', strtotime($data['deadline']));
                                            ?>
                                        </p>
                                        <a href="preview.php?id=<?php echo $data['id'] ?>" class="btn btn-sm btn-dark text-light">
                                            Submit <i class="bi bi-arrow-right-circle-fill"></i>
                                        </a>
                                        <!-- <p class="submitted">Mengumpulkan : Senin, 24 Maret 2025 - 00:23</p> -->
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
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            function confirmDelete(id){
                Swal.fire({
                    title: "Yakin ingin menghapus?",
                    text: "Data yang sudah dihapus tidak bisa dikembalikan!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#000000",
                    cancelButtonColor: "#6C757D",
                    confirmButtonText: "Ya, hapus!",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed){
                        window.location.href = 'delete.php?id=' + id;
                    }
                });
            }
        </script>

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

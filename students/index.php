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
        <title>Students | EEPISubmit</title>
        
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
                                    <h5 class="m-b-10">Students</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Home</a></li>
                                    <li class="breadcrumb-item"><a href="javascript: void(0)">Pages</a></li>
                                    <li class="breadcrumb-item" aria-current="page">Students</li>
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
                                    <h4 class="card-title">Student Data</h4>
                                    <p class="card-subtitle">
                                        Electronic Engineering Polytechnic Institute of Surabaya
                                    </p>
                                </div>
                                <div class="ms-auto mt-3 mt-md-0">
                                    <button class="btn btn-dark me-2" type="button" onclick="window.location.href='insert.php'">Add Data</a></button>
                                </div>
                            </div>
                            <div class="table-responsive mt-4">
                                <table class="table mb-0 text-nowrap varient-table align-middle fs-3">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="px-0 text-muted">#</th>
                                            <th scope="col" class="px-0 text-muted">Students</th>
                                            <th scope="col" class="px-0 text-muted">Class</th>
                                            <th scope="col" class="px-0 text-muted">Email</th>
                                            <th scope="col" class="px-0 text-muted">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            include "../connection.php";
                                                
                                            $keyword    = isset($_GET['keyword']) ? mysqli_real_escape_string($con, $_GET['keyword']) : '';
                                            $keyword    = isset($_GET['keyword']) ? mysqli_real_escape_string($con, $_GET['keyword']) : '';
                                            $sql        = "SELECT m.*, p.jenjang, p.jurusan FROM mahasiswa m LEFT JOIN prodi p ON m.id_prodi = p.id_prodi";

                                            $defaultImage   = '../assets/images/user/avatar.jpg';
                                            $imagePath      = (!empty($user['image'])) ? 'uploads/' . $user['image'] : $defaultImage;
                                            
                                            if(!empty($keyword)){
                                                $sql .= " WHERE 
                                                    m.nrp      LIKE '%$keyword%' OR
                                                    m.nama     LIKE '%$keyword%' OR
                                                    m.kelas    LIKE '%$keyword%' OR 
                                                    m.email    LIKE '%$keyword%' OR
                                                    p.jurusan  LIKE '%$keyword%' OR
                                                    p.jenjang  LIKE '%$keyword%'";
                                            }

                                            $sql .= " ORDER BY m.nrp ASC";

                                            $yield  = mysqli_query($con, $sql);
                                            $no     = 0;
                        
                                            while($data = mysqli_fetch_array($yield)){
                                                $no++;
                                        ?>
                                        <tr>
                                            <th><?php echo $no;?></th>
                                            <td class="px-0">
                                                <div class="d-flex align-items-center">
                                                    <img src="<?= $imagePath ?>" class="rounded-circle" width="40" alt="flexy" />
                                                    <div class="ms-3">
                                                        <h6 class="mb-0 fw-bolder"><?php echo $data["nrp"]?></h6>
                                                        <span class="text-muted"><a href="preview.php?id=<?php echo $data['id']; ?>" class="text-decoration-none text-black"><?php echo $data["nama"]; ?></a></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-0"><?php echo $data['jenjang'] . ' ' . $data['jurusan'] . ' ' . $data['kelas']; ?></td>
                                            <td class="px-0"><?php echo $data["email"]; ?></td>
                                            <td class="px-0">
                                                <i class="bi bi-eye text-primary" role="button" onclick="window.location.href='preview.php?id=<?php echo $data['id']?>'"></i>
                                                <i class="bi bi-pencil-square text-warning" role="button" onclick="window.location.href='update.php?id=<?php echo $data['id']?>'"></i>
                                                <i class="bi bi-trash3-fill text-danger" role="button" onclick="confirmDelete(<?php echo $data['id']; ?>)"></i>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <?php
                                            }
                                    ?>
                                </table>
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
                    if(result.isConfirmed){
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

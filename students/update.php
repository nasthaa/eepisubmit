<?php
    session_start();

    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }

    include "../connection.php";
    
    if(!function_exists('input')){
        function input($data){
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }
    }
    
    if(isset($_GET['id'])){
        $id    = input($_GET['id']);

        $sql   = "SELECT * FROM mahasiswa WHERE id = '$id'";
        $yield = mysqli_query($con, $sql);
        $data  = mysqli_fetch_assoc($yield); 
    }

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $id         = input($_POST["id"]);
        $nrp        = input($_POST["nrp"]);
        $nama       = input($_POST["nama"]);
        $id_prodi   = input($_POST["id_prodi"]);
        $kelas      = input($_POST["kelas"]);
        $temp_lahir = input($_POST["temp_lahir"]);
        $tgl_lahir  = input($_POST["tgl_lahir"]);
        $lp         = input($_POST["lp"]);
        $alamat     = input($_POST["alamat"]);
        $no_hp      = input($_POST["no_hp"]);
        $email      = input($_POST["email"]);
        $sekolah    = input($_POST["sekolah"]);
        $matkul_fav = input($_POST["matkul_fav"]);

        $sql = "UPDATE mahasiswa SET
            nrp        = '$nrp',
            nama       = '$nama',
            id_prodi   = '$id_prodi',
            kelas      = '$kelas',
            temp_lahir = '$temp_lahir',
            tgl_lahir  = '$tgl_lahir',
            lp         = '$lp',
            alamat     = '$alamat',
            no_hp      = '$no_hp',
            email      = '$email',
            sekolah    = '$sekolah',
            matkul_fav = '$matkul_fav'
        WHERE id = '$id'";

        $yield = mysqli_query($con, $sql);

        if($yield){
            $_SESSION['success'] = "Student data updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update data!";
        }

        header("Location: index.php");
        exit;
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
                                    <li class="breadcrumb-item"><a href="index.php">Students</a></li>
                                    <li class="breadcrumb-item" aria-current="page">Add Data</li>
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
                                    <h4 class="card-title">Students</h4>
                                    <p class="card-subtitle">
                                        Electronic Engineering Polytechnic Institute of Surabaya
                                    </p>
                                </div>
                            </div>
                            <form action="<?php echo $_SERVER["PHP_SELF"]?>" method="POST" class="mt-4">
                                <div class="mb-3 row">
                                    <label for="nrp" class="col-sm-2 col-form-label">NRP</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="nrp" name="nrp" value="<?php echo $data['nrp']; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="nama" class="col-sm-2 col-form-label">Nama</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $data['nama']; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="id_prodi" class="col-sm-2 col-form-label">Program Studi</label>
                                    <div class="col-sm-4">
                                        <select class="form-control" id="id_prodi" name="id_prodi" required>
                                            <option value="" disabled <?php echo empty($data['id_prodi']) ? 'selected' : ''; ?>>- Pilih Program Studi -</option>
                                            <?php
                                                $query = "SELECT * FROM prodi ORDER BY jenjang, jurusan";
                                                $result = mysqli_query($con, $query);
                                                
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    $selected = ($data['id_prodi'] == $row['id_prodi']) ? 'selected' : '';
                                                    $display = $row['jenjang'] . " " . $row['jurusan'];
                                                    echo "<option value='" . $row['id_prodi'] . "' $selected>$display</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <label for="kelas" class="col-sm-2 col-form-label">Kelas</label>
                                    <div class="col-sm-4">
                                        <select class="form-control" id="kelas" name="kelas" required>
                                            <option value="" disabled selected>- Pilih Kelas -</option>
                                            <option value="A" <?php echo ($data['kelas'] == 'A' ? 'selected' : ''); ?>>A</option>
                                            <option value="B" <?php echo ($data['kelas'] == 'B' ? 'selected' : ''); ?>>B</option>
                                            <option value="C" <?php echo ($data['kelas'] == 'C' ? 'selected' : ''); ?>>C</option>
                                            <option value="D" <?php echo ($data['kelas'] == 'D' ? 'selected' : ''); ?>>D</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="temp_lahir" class="col-sm-2 col-form-label">Tempat Lahir</label>
                                    <div class="col-sm-4">
                                        <input type="text" class="form-control" id="temp_lahir" name="temp_lahir" value="<?php echo $data['temp_lahir']; ?>" required>
                                    </div>
                                    <label for="tgl_lahir" class="col-sm-2 col-form-label">Tanggal Lahir</label>
                                    <div class="col-sm-4">
                                        <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" value="<?php echo $data['tgl_lahir']; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="lp" class="col-sm-2 col-form-label">Jenis Kelamin</label>
                                    <div class="col-sm-10">
                                        <select class="form-control" id="lp" name="lp" required>
                                            <option value="" disabled selected>- Pilih L/P -</option>
                                            <option value="Laki-laki" <?php echo ($data['lp'] == 'Laki-laki' ? 'selected' : ''); ?>>Laki-laki</option>
                                            <option value="Perempuan" <?php echo ($data['lp'] == 'Perempuan' ? 'selected' : ''); ?>>Perempuan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="alamat" class="col-sm-2 col-form-label">Alamat</label>
                                    <div class="col-sm-10">
                                        <textarea class="form-control" id="alamat" name="alamat" required><?php echo $data['alamat']; ?></textarea>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="no_hp" class="col-sm-2 col-form-label">No. Telepon</label>
                                    <div class="col-sm-4">
                                        <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?php echo $data['no_hp']; ?>" required>
                                    </div>
                                    <label for="email" class="col-sm-2 col-form-label">Email</label>
                                    <div class="col-sm-4">
                                        <input type="email" class="form-control" id="email" name="email" value="<?php echo $data['email']; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="sekolah" class="col-sm-2 col-form-label">Asal Sekolah</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="sekolah" name="sekolah" value="<?php echo $data['sekolah']; ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="matkul_fav" class="col-sm-2 col-form-label">Mata Kuliah Favorit</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="matkul_fav" name="matkul_fav" value="<?php echo $data['matkul_fav']; ?>" required>
                                    </div>
                                </div>
                                <input type="hidden" name="id" value="<?php echo $data['id']; ?>" />
                                <div class="pt-3">
                                    <button type="submit" class="btn btn-dark">Simpan</button>
                                </div>
                            </form>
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

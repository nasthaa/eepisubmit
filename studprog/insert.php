<?php
    session_start();

    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }

    include "../connection.php";

    function input($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $jenjang = input($_POST["jenjang"]);
        $jurusan = input($_POST["jurusan"]);

        $check_sql = "SELECT * FROM prodi WHERE jenjang='$jenjang' AND jurusan='$jurusan'";
        $check_result = mysqli_query($con, $check_sql);

        if(mysqli_num_rows($check_result) > 0){
            $_SESSION['error'] = "A study program with the same degree level and major already exists!";
            header("Location: index.php");
            exit;
        }

        $sql = "INSERT INTO prodi(jenjang, jurusan) VALUES ('$jenjang', '$jurusan')";
        $yield = mysqli_query($con, $sql);

        if($yield){
            $_SESSION['success'] = "Student data added successfully!";
        } else {
            $_SESSION['error'] = "Failed to add data!";
        }

        header("Location: index.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Study Program | EEPISubmit</title>
        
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
                                    <h5 class="m-b-10">Study Program</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Home</a></li>
                                    <li class="breadcrumb-item"><a href="javascript: void(0)">Pages</a></li>
                                    <li class="breadcrumb-item"><a href="index.php">Study Program</a></li>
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
                                    <h4 class="card-title">Study Program</h4>
                                    <p class="card-subtitle">
                                        Electronic Engineering Polytechnic Institute of Surabaya
                                    </p>
                                </div>
                            </div>
                            <?php 
                                if(isset($error_message))
                                    echo "<div class='alert alert-danger'>$error_message</div>";
                            ?>
                            <form action="<?php echo $_SERVER["PHP_SELF"]?>" method="POST" class="mt-4">
                                <div class="mb-3 row">
                                    <label for="jenjang" class="col-sm-2 col-form-label">Jenjang</label>
                                    <div class="col-sm-3">
                                        <select class="form-control" id="jenjang" name="jenjang" required>
                                            <option value="" disabled selected>- Pilih Jenjang -</option>
                                            <option value="D3">D3</option>
                                            <option value="S.Tr.">S.Tr.</option>
                                            <option value="S.Tr. LJ">S.Tr. LJ</option>
                                            <option value="PJJ D4">PJJ D4</option>
                                            <option value="PJJ D3">PJJ D3</option>
                                        </select>
                                    </div>
                                    <label for="jurusan" class="col-sm-2 col-form-label">Jurusan</label>
                                    <div class="col-sm-5">
                                        <select class="form-control" id="jurusan" name="jurusan" required>
                                            <option value="" disabled selected>- Pilih Jurusan -</option>
                                        </select>
                                    </div>
                                </div>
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
        <script>
            const jurusanByJenjang = {
                "D3": [
                    "Teknik Elektronika",
                    "Teknik Elekrto Industri",
                    "Teknik Telekomunikasi",
                    "Teknik Informatika",
                    "Multimedia Broadcasting"
                ],
                "S.Tr.": [
                    "Teknik Elektronika",
                    "Teknik Elekrto Industri",
                    "Teknik Telekomunikasi",
                    "Teknologi Rekayasa Internet",
                    "Teknik Informatika",
                    "Teknik Komputer",
                    "Sains Data Terapan",
                    "Teknik Mekatronika",
                    "Sistem Pembangkit Energi",
                    "Teknologi Game",
                    "Teknologi Rekasaya Multimedia"
                ],
                "S.Tr. LJ": [
                    "Teknik Elektronika",
                    "Teknik Elekrto Industri",
                    "Teknik Telekomunikasi",
                    "Teknik Informatika"
                ],
                "PJJ D4": [
                    "Teknik Telekomunikasi"
                ],
                "PJJ D3": [
                    "Teknik Informatika"
                ]
            };

            const jenjangSelect = document.getElementById('jenjang');
            const jurusanSelect = document.getElementById('jurusan');

            jenjangSelect.addEventListener('change', function() {
                const selectedJenjang = this.value;
                const jurusanOptions = jurusanByJenjang[selectedJenjang] || [];

                jurusanSelect.innerHTML = '<option value="" disabled selected>- Pilih Jurusan -</option>';

                jurusanOptions.forEach(jurusan => {
                    const option = document.createElement('option');
                    option.value = jurusan;
                    option.textContent = jurusan;
                    jurusanSelect.appendChild(option);
                });

                jurusanSelect.disabled = jurusanOptions.length === 0;
            });

            jurusanSelect.disabled = true;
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

<?php
    session_start();

    if(!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    include "../connection.php";

    // Process form submission
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $title = mysqli_real_escape_string($con, $_POST['title']);
        $id_matkul = mysqli_real_escape_string($con, $_POST['id_matkul']);
        $description = mysqli_real_escape_string($con, $_POST['description']);
        $deadline = mysqli_real_escape_string($con, $_POST['deadline']);
        $level = mysqli_real_escape_string($con, $_POST['level']);
        $major = mysqli_real_escape_string($con, $_POST['major']);
        $class = mysqli_real_escape_string($con, $_POST['class']);
        $admission = mysqli_real_escape_string($con, $_POST['admission']);
        $campus = mysqli_real_escape_string($con, $_POST['campus']);
        $created_by = $_SESSION['user_id'];

        // Handle file upload
        $file_path = '';
        if(isset($_FILES['file_path']) && $_FILES['file_path']['error'] == UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['file_path']['tmp_name'];
            $file_name = basename($_FILES['file_path']['name']);
            $upload_dir = "../uploads/";
            
            // Create upload directory if it doesn't exist
            if(!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            move_uploaded_file($file_tmp, $upload_dir . $file_name);
            $file_path = $file_name;
        }

        $sql = "INSERT INTO assignments (title, id_matkul, description, file_path, deadline, created_by, campus, level, major, class, admission) 
                VALUES ('$title', '$id_matkul', '$description', '$file_path', '$deadline', '$created_by', '$campus', '$level', '$major', '$class', '$admission')";

        if(mysqli_query($con, $sql)) {
            $_SESSION['success'] = "Task successfully added!";
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['error'] = "Error: " . mysqli_error($con);
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Add New Task | EEPISubmit</title>
        
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="Mantis is made using Bootstrap 5 design framework. Download the free admin template & use it for your project.">
        <meta name="keywords" content="Mantis, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template">
        <meta name="author" content="CodedThemes">

        <link rel="icon" href="../assets/images/favicon.png" type="image/x-icon"> 
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
        <link rel="stylesheet" href="../assets/fonts/tabler-icons.min.css">
        <link rel="stylesheet" href="../assets/fonts/feather.css">
        <link rel="stylesheet" href="../assets/fonts/fontawesome.css">
        <link rel="stylesheet" href="../assets/fonts/material.css">
        <link rel="stylesheet" href="../assets/css/style.css" id="main-style-link">
        <link rel="stylesheet" href="../assets/css/style-preset.css">
    </head>
    <body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
        <?php include '../components.php'; ?>

        <div class="pc-container">
            <div class="pc-content">
                <div class="page-header">
                    <div class="page-block">
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <div class="page-header-title">
                                    <h5 class="m-b-10">Add New Task</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Pages</a></li>
                                    <li class="breadcrumb-item"><a href="index.php">Tasks</a></li>
                                    <li class="breadcrumb-item" aria-current="page">New Task</li>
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
                                    <h4 class="card-title">Add New Task</h4>
                                    <p class="card-subtitle">
                                        Electronic Engineering Polytechnic Institute of Surabaya
                                    </p>
                                </div>
                            </div>
                            <?php
                                if(isset($_SESSION['success'])) {
                                    echo "<div class='mt-4 alert alert-success d-flex align-items-center alert-dismissible fade show mb-3' role='alert'>
                                        <i class='bi bi-check-circle-fill me-2'></i>
                                        <div><strong>Success!</strong> {$_SESSION['success']}</div>
                                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                    </div>";
                                    unset($_SESSION['success']);
                                }

                                if(isset($_SESSION['error'])) {
                                    echo "<div class='mt-4 alert alert-danger d-flex align-items-center alert-dismissible fade show mb-3' role='alert'>
                                        <i class='bi bi-x-circle-fill me-2'></i>
                                        <div><strong>Error!</strong> {$_SESSION['error']}</div>
                                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                    </div>";
                                    unset($_SESSION['error']);
                                }
                            ?>
                            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" enctype="multipart/form-data" class="mt-4">
                                <div class="mb-3 row">
                                    <label for="title" class="col-sm-2 col-form-label">Judul Tugas</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="title" name="title" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3 row">
                                    <label for="id_matkul" class="col-sm-2 col-form-label">Mata Kuliah</label>
                                    <div class="col-sm-10">
                                        <select class="form-control" id="id_matkul" name="id_matkul" required>
                                            <option value="" disabled selected>- Pilih Mata Kuliah -</option>
                                            <?php
                                                $query = "SELECT * FROM study ORDER BY study";
                                                $result = mysqli_query($con, $query);
                                                
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    $display = $row['study'];
                                                    echo "<option value='" . $row['id_matkul'] . "'>" . $display . "</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="mb-3 row">
                                    <label for="description" class="col-sm-2 col-form-label">Deskripsi</label>
                                    <div class="col-sm-10">
                                        <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                                    </div>
                                </div>
                                
                                <div class="mb-3 row">
                                    <label for="file_path" class="col-sm-2 col-form-label">Lampiran File</label>
                                    <div class="col-sm-4">
                                        <input class="form-control" id="file_path" name="file_path" type="file">
                                    </div>
                                    <label for="deadline" class="col-sm-2 col-form-label">Tenggat Waktu</label>
                                    <div class="col-sm-4">
                                        <input type="datetime-local" class="form-control" id="deadline" name="deadline" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3 row">
                                    <label for="level" class="col-sm-2 col-form-label">Jenjang Pendidikan</label>
                                    <div class="col-sm-4">
                                        <select class="form-control" id="level" name="level" required>
                                            <option value="" disabled selected>- Pilih Jenjang -</option>
                                            <option value="D3">D3</option>
                                            <option value="S.Tr.">S. Tr.</option>
                                            <option value="S.Tr. LJ">S.Tr. LJ</option>
                                            <option value="PJJ D3">PJJ D3</option>
                                            <option value="PJJ D4">PJJ D4</option>
                                        </select>
                                    </div>
                                    <label for="major" class="col-sm-2 col-form-label">Program Studi</label>
                                    <div class="col-sm-4">
                                        <select class="form-control" id="major" name="major" required>
                                            <option value="" disabled selected>- PIlih Program Studi -</option>
                                            <option value="Teknik Elektronika">Teknik Elektronika</option>
                                            <option value="Teknik Telekomunikasi">Teknik Telekomunikasi</option>
                                            <option value="Teknik Elektro Industri">Teknik Elektro Industri</option>
                                            <option value="Teknologi Rekayasa Internet">Teknologi Rekayasa Internet</option>
                                            <option value="Teknik Informatika">Teknik Informatika</option>
                                            <option value="Teknik Komputer">Teknik Komputer</option>
                                            <option value="Sains Data Terapan">Sains Data Terapan</option>
                                            <option value="Teknologi Game">Teknologi Game</option>
                                            <option value="Teknologi Rekayasa Multimedia">Teknologi Rekayasa Multimedia</option>
                                            <option value="Teknologi Multimedia Broadcasting">Teknologi Multimedia Broadcasting</option>
                                            <option value="Teknik Mekatronika">Teknik Mekatronika</option>
                                            <option value="Sistem Pembangkit Energi">Sistem Pembangkit Energi</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="mb-3 row">
                                    <label for="class" class="col-sm-2 col-form-label">Kelas</label>
                                    <div class="col-sm-4">
                                        <select class="form-control" id="class" name="class" required>
                                            <option value="" disabled selected>- Pilih Kelas -</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                        </select>
                                    </div>
                                    <label for="admission" class="col-sm-2 col-form-label">Tahun Masuk</label>
                                    <div class="col-sm-4">
                                        <select class="form-control" id="admission" name="admission" required>
                                            <option value="" disabled selected>- Pilih Tahun Masuk -</option>
                                            <?php
                                                $current_year = date("Y");
                                                for($i = $current_year - 1; $i >= $current_year - 5; $i--) {
                                                    echo "<option value='$i'>$i</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="mb-3 row">
                                    <label for="campus" class="col-sm-2 col-form-label">Kampus</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="campus" name="campus" value="Electronic Engineering Polytechnic Institute of Surabaya" required>
                                    </div>
                                </div>
                                
                                <div class="pt-3">
                                    <button type="submit" class="btn btn-dark me-2">Save</button>
                                    <a href="index.php" class="btn btn-outline-secondary">Back</a>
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

        <script src="../assets/js/plugins/popper.min.js"></script>
        <script src="../assets/js/plugins/simplebar.min.js"></script>
        <script src="../assets/js/plugins/bootstrap.min.js"></script>
        <script src="../assets/js/fonts/custom-font.js"></script>
        <script src="../assets/js/pcoded.js"></script>
        <script src="../assets/js/plugins/feather.min.js"></script>

        <script>
            // Initialize form validation
            document.querySelector('form').addEventListener('submit', function(e) {
                const deadline = document.getElementById('deadline').value;
                const now = new Date();
                const selectedDate = new Date(deadline);
                
                if(selectedDate <= now) {
                    alert('Deadline must be greater than current time');
                    e.preventDefault();
                }
            });
        </script>
    </body>
</html>
<?php mysqli_close($con); ?>
<?php
    session_start();

    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }

    include '../connection.php';

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $_SESSION['old_input'] = $_POST;

        $index      = mysqli_real_escape_string($con, htmlspecialchars(trim($_POST['index'])));
        $name       = mysqli_real_escape_string($con, htmlspecialchars(trim($_POST['name'])));
        $username   = mysqli_real_escape_string($con, htmlspecialchars(trim($_POST['username'])));
        $email      = mysqli_real_escape_string($con, htmlspecialchars(trim($_POST['email'])));
        $phone      = mysqli_real_escape_string($con, htmlspecialchars(trim($_POST['phone'])));
        $campus     = mysqli_real_escape_string($con, htmlspecialchars(trim($_POST['campus'])));
        $department = mysqli_real_escape_string($con, htmlspecialchars(trim($_POST['department'])));
        $level      = mysqli_real_escape_string($con, htmlspecialchars(trim($_POST['level'])));
        $major      = mysqli_real_escape_string($con, htmlspecialchars(trim($_POST['major'])));
        $class      = mysqli_real_escape_string($con, htmlspecialchars(trim($_POST['class'])));
        $admission  = mysqli_real_escape_string($con, htmlspecialchars(trim($_POST['admission'])));
        $address    = mysqli_real_escape_string($con, htmlspecialchars(trim($_POST['address'])));
        $country    = mysqli_real_escape_string($con, htmlspecialchars(trim($_POST['country'])));
        $role       = mysqli_real_escape_string($con, htmlspecialchars(trim($_POST['role'])));
        $password   = mysqli_real_escape_string($con, htmlspecialchars(trim($_POST['password'])));

        $check_query  = "SELECT * FROM user WHERE username = ? OR email = ?";
        $check_stmt   = mysqli_prepare($con, $check_query);
                        mysqli_stmt_bind_param($check_stmt, "ss", $username, $email);
                        mysqli_stmt_execute($check_stmt);
        $result       = mysqli_stmt_get_result($check_stmt);
        
        if(mysqli_num_rows($result) > 0){
            $existing_user = mysqli_fetch_assoc($result);
            
            if($existing_user['username'] == $username && $existing_user['email'] == $email){
                $_SESSION['error'] = "Username and email already registered!";
            } 
            elseif($existing_user['username'] == $username){
                $_SESSION['error'] = "Username already registered! Please choose a different username.";
            } 
            elseif($existing_user['email'] == $email){
                $_SESSION['error'] = "Email already registered! Please use a different email address.";
            }
            
            header("Location: insert.php");
            exit();
        }
        mysqli_stmt_close($check_stmt);

        $hashed_password = md5($password);
        
        $imageName  = '';

        if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){
            $uploadDir = '../uploads/';
            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
            $fileType = $_FILES['image']['type'];

            if(in_array($fileType, $allowedTypes)){
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $imageName = uniqid('img_') . '.' . $ext;
                $targetPath = $uploadDir . $imageName;

                if(!is_dir($uploadDir)){
                    mkdir($uploadDir, 0755, true);
                }

                if(!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)){
                    $_SESSION['error'] = "Failed to upload image.";
                    header("Location: insert.php");
                    exit();
                }
            }else{
                $_SESSION['error'] = "Invalid file type. Only JPG, PNG, and GIF are allowed.";
                header("Location: insert.php");
                exit();
            }
        }

        $sql = "INSERT INTO user (`index`, name, username, email, phone, campus, department, level, major, class, admission, image, address, country, role, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($con, $sql);

        if($stmt){
            mysqli_stmt_bind_param($stmt, "ssssssssssssssss",
                $index, $name, $username, $email, $phone, $campus,
                $department, $level, $major, $class, $admission,
                $imageName, $address, $country, $role, $hashed_password
            );

            if(mysqli_stmt_execute($stmt)){
                unset($_SESSION['old_input']);
                $_SESSION['success'] = "New user has been added successfully!";
                header("Location: index.php");
                exit();
            }else{
                $_SESSION['error'] = "Failed to add user: " . mysqli_error($con);
                header("Location: index.php");
                exit();
            }
            mysqli_stmt_close($stmt);
        }else{
            $_SESSION['error'] = "Database error: " . mysqli_error($con);
            header("Location: index.php");
            exit();
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Add User | EEPISubmit</title>
        
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="EEPISubmit is a submission system for Electronic Engineering Polytechnic Institute of Surabaya">
        <meta name="keywords" content="EEPISubmit, EEPIS, PENS, Submission System">
        <meta name="author" content="EEPISubmit Team">

        <link rel="icon" href="../assets/images/favicon.png" type="image/x-icon"> 
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
        <link rel="stylesheet" href="../assets/fonts/tabler-icons.min.css">
        <link rel="stylesheet" href="../assets/fonts/feather.css">
        <link rel="stylesheet" href="../assets/fonts/fontawesome.css">
        <link rel="stylesheet" href="../assets/fonts/material.css">
        <link rel="stylesheet" href="../assets/css/style.css">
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
                                    <h5 class="m-b-10">User Management</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Other</a></li>
                                    <li class="breadcrumb-item"><a href="index.php">User</a></li>
                                    <li class="breadcrumb-item" aria-current="page">Add New</li>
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
                                    <h4 class="card-title">Add New User</h4>
                                    <p class="card-subtitle">
                                        Electronic Engineering Polytechnic Institute of Surabaya
                                    </p>
                                </div>
                            </div>
                            <?php
                                if(isset($_SESSION['success'])){
                                    echo "<div class='mt-4 alert alert-success d-flex align-items-center alert-dismissible fade show mb-3' role='alert'>
                                        <i class='bi bi-check-circle-fill me-2'></i>
                                        <div><strong>Success!</strong> {$_SESSION['success']}</div>
                                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                    </div>";
                                    unset($_SESSION['success']);
                                }

                                if(isset($_SESSION['error'])){
                                    echo "<div class='mt-4 alert alert-danger d-flex align-items-center alert-dismissible fade show mb-3' role='alert'>
                                        <i class='bi bi-x-circle-fill me-2'></i>
                                        <div><strong>Error!</strong> {$_SESSION['error']}</div>
                                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                    </div>";
                                    unset($_SESSION['error']);
                                }
                            ?>
                            <form method="POST" action="insert.php" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-3 border-right">
                                        <div class="d-flex flex-column align-items-center text-center">
                                            <div class="position-relative mt-4">
                                                <img id="profile-preview" src="../assets/images/user/avatar.jpg" class="rounded-circle" width="200" height="200" style="object-fit: cover;">
                                                <label for="image-upload" class="position-absolute bottom-0 end-0 bg-white border border-2 d-flex justify-content-center align-items-center" style="cursor: pointer; width: 40px; height: 40px; border-radius: 50%;">
                                                    <i class="bi bi-pencil-fill" style="font-size: 20px;"></i>
                                                </label>
                                                <input type="file" id="image-upload" name="image" accept="image/*" style="display: none;">
                                            </div>
                                        </div>
                                    </div>                                
                                    <div class="col-md-5 border-right">
                                        <div class="px-2">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="labels mt-3 mb-2">Nomor Induk</label>
                                                    <input name="index" type="text" class="form-control" value="<?= isset($_SESSION['old_input']['index']) ? htmlspecialchars($_SESSION['old_input']['index']) : '' ?>" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="labels mt-3 mb-2">Username</label>
                                                    <input name="username" type="text" class="form-control" value="<?= isset($_SESSION['old_input']['username']) ? htmlspecialchars($_SESSION['old_input']['username']) : '' ?>" required>
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="labels mt-3 mb-2">Nama</label>
                                                    <input name="name" type="text" class="form-control" value="<?= isset($_SESSION['old_input']['name']) ? htmlspecialchars($_SESSION['old_input']['name']) : '' ?>" required>
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="labels mt-3 mb-2">Email</label>
                                                    <input name="email" type="email" class="form-control" value="<?= isset($_SESSION['old_input']['email']) ? htmlspecialchars($_SESSION['old_input']['email']) : '' ?>" required>
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="labels mt-3 mb-2">No. Telepon</label>
                                                    <input name="phone" type="text" class="form-control" value="<?= isset($_SESSION['old_input']['phone']) ? htmlspecialchars($_SESSION['old_input']['phone']) : '' ?>" required>
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="labels mt-3 mb-2">Alamat</label>
                                                    <textarea name="address" type="text" class="form-control" required><?= isset($_SESSION['old_input']['address']) ? htmlspecialchars($_SESSION['old_input']['address']) : '' ?></textarea>
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="labels mt-3 mb-2">Password</label>
                                                    <input name="password" type="password" class="form-control" value="<?= isset($_SESSION['old_input']['password']) ? htmlspecialchars($_SESSION['old_input']['password']) : '' ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="px-2">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h4 class="text-right">Informasi Khusus</h4>
                                            </div>
                                            <div class="col-md-12">
                                                <label class="labels mt-3 mb-2">Kampus</label>
                                                <select class="form-control" id="campus" name="campus" required>
                                                    <option value="" disabled selected>- Pilih Kampus -</option>
                                                    <option value="Surabaya">Surabaya (Utama)</option>
                                                    <option value="Lamongan">PSDKU Lamongan</option>
                                                    <option value="Sumenep">PSDKU Sumenep</option>
                                                    <option value="PJJ">PJJ</option>
                                                </select>
                                            </div>
                                            <div class="col-md-12">
                                                <label class="labels mt-3 mb-2">Departemen</label>
                                                <select class="form-control" id="department" name="department">
                                                    <option value="" disabled selected>- Pilih Departemen -</option>
                                                    <option value="Teknik Elektro">Teknik Elektro</option>
                                                    <option value="Teknik Informatika dan Komputer">Teknik Informatika dan Komputer</option>
                                                    <option value="Teknologi Multimedia Kreatif">Teknologi Multimedia Kreatif</option>
                                                    <option value="Teknik Mekanika Energi">Teknik Mekanika Energi</option>
                                                </select>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label class="labels mt-3 mb-2">Jenjang</label>
                                                    <select class="form-control" id="level" name="level">
                                                        <option value="" disabled selected>- Pilih Jenjang -</option>
                                                        <option value="D3">D3</option>
                                                        <option value="S.Tr.">S.Tr.</option>
                                                        <option value="S.Tr. LJ">S.Tr. LJ</option>
                                                        <option value="PJJ D4">PJJ D4</option>
                                                        <option value="PJJ D3">PJJ D3</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-8">
                                                    <label class="labels mt-3 mb-2">Program Studi</label>
                                                    <select class="form-control" id="major" name="major">
                                                        <option value="" disabled selected>- Pilih Program Studi -</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="labels mt-3 mb-2">Kelas</label>
                                                    <select class="form-control" id="class" name="class">
                                                        <option value="" disabled selected>- Pilih Kelas -</option>
                                                        <option value="A">A</option>
                                                        <option value="B">B</option>
                                                        <option value="C">C</option>
                                                        <option value="D">D</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="labels mt-3 mb-2">Tahun Masuk</label>
                                                    <select class="form-control" id="admission" name="admission" required>
                                                        <option value="" disabled selected>- Pilih Tahun Masuk -</option>
                                                        <option value="2021">2021</option>
                                                        <option value="2022">2022</option>
                                                        <option value="2023">2023</option>
                                                        <option value="2024">2024</option>
                                                    </select>
                                                </div>
                                            </div>         
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="labels mt-3 mb-2">Roles</label>
                                                    <select class="form-control" id="role" name="role" required>
                                                        <option value="" disabled selected>- Pilih Role -</option>
                                                        <option value="User">User</option>
                                                        <option value="Admin">Admin</option>
                                                        <option value="Master">Master</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="labels mt-3 mb-2">Negara</label>
                                                    <select class="form-control" id="country" name="country" required>
                                                        <option value="" disabled selected>- Pilih Negara -</option>
                                                        <option value="Indonesia">Indonesia</option>
                                                        <option value="Singapura">Singapura</option>
                                                        <option value="Malaysia">Malaysia</option>
                                                    </select>
                                                </div>
                                            </div>                
                                            <div class="mt-4">
                                                <button class="btn btn-dark profile-button me-2" type="submit">Save Profile</button>
                                                <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
                                            </div>
                                        </div>
                                    </div>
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
                        <p class="m-0">EEPISubmit - Copyright © <?= date('Y') ?> <a href="https://www.pens.ac.id/">EEPIS</a>.</p>
                    </div>
                </div>
            </div>
        </footer>
        <script>
            document.addEventListener('DOMContentLoaded', function(){
                document.getElementById('image-upload').addEventListener('change', function(event){    
                    const file = event.target.files[0];
                    const preview = document.getElementById('profile-preview');

                    if(file && file.type.startsWith('image/')){
                        const reader = new FileReader();
                        reader.onload = function(e){
                            preview.src = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                });

                const campusSelect = document.getElementById('campus');
                const departmentSelect = document.getElementById('department');
                const levelSelect = document.getElementById('level');
                const majorSelect = document.getElementById('major');
                const classSelect = document.getElementById('class');

                const departmentDiv = departmentSelect.closest('.col-md-12');
                const classDiv = classSelect.closest('.col-md-6');

                const majors ={
                    'Surabaya': {
                        'Teknik Elektro': {
                            'D3': ['Teknik Elektronika', 'Teknik Telekomunikasi', 'Teknik Elektro Industri'],
                            'S.Tr.': ['Teknik Elektronika', 'Teknik Telekomunikasi', 'Teknik Elektro Industri', 'Teknologi Rekayasa Internet'],
                            'S.Tr. LJ': ['Teknik Elektronika', 'Teknik Telekomunikasi', 'Teknik Elektro Industri']
                        },
                        'Teknik Informatika dan Komputer': {
                            'D3': ['Teknik Informatika'],
                            'S.Tr.': ['Teknik Informatika', 'Teknik Komputer', 'Sains Data Terapan'],
                            'S.Tr. LJ': ['Teknik Informatika']
                        },
                        'Teknologi Multimedia Kreatif': {
                            'D3': ['Teknologi Multimedia Broadcasting'],
                            'S.Tr.': ['Teknologi Game', 'Teknologi Rekayasa Multimedia']
                        },
                        'Teknik Mekanika Energi': {
                            'S.Tr.': ['Teknik Mekatronika', 'Sistem Pembangkit Energi']
                        }
                    },
                    'Lamongan': {
                        'D3': ['Teknik Informatika', 'Teknologi Multimedia Broadcasting']
                    },
                    'Sumenep': {
                        'D3': ['Teknik Informatika', 'Teknologi Multimedia Broadcasting']
                    },
                    'PJJ': {
                        'PJJ D3': ['Teknik Informatika'],
                        'PJJ D4': ['Telekomunikasi']
                    }
                };

                function toggleDepartmentVisibility(){
                    const campus = campusSelect.value;
                    if(campus === 'Surabaya'){
                        departmentDiv.style.display = 'block';
                    }else{
                        departmentDiv.style.display = 'none';
                        departmentSelect.selectedIndex = 0;
                    }
                    updateLevelOptions();
                }

                function updateLevelOptions(){
                    const campus = campusSelect.value;
                    const dept = departmentSelect.value;

                    levelSelect.innerHTML = '';
                    levelSelect.appendChild(new Option('- Pilih Jenjang -', '', true, true));
                    levelSelect.options[0].disabled = true;

                    if(campus === 'Surabaya'){
                        if(dept === 'Teknik Mekanika Energi'){
                            levelSelect.appendChild(new Option('S.Tr.', 'S.Tr.'));
                        }else if(dept === 'Teknologi Multimedia Kreatif'){
                            levelSelect.appendChild(new Option('D3', 'D3'));
                            levelSelect.appendChild(new Option('S.Tr.', 'S.Tr.'));
                        }else{
                            levelSelect.appendChild(new Option('D3', 'D3'));
                            levelSelect.appendChild(new Option('S.Tr.', 'S.Tr.'));
                            levelSelect.appendChild(new Option('S.Tr. LJ', 'S.Tr. LJ'));
                        }
                    }else if(campus === 'Lamongan' || campus === 'Sumenep'){
                        levelSelect.appendChild(new Option('D3', 'D3'));
                    }else if(campus === 'PJJ'){
                        levelSelect.appendChild(new Option('PJJ D3', 'PJJ D3'));
                        levelSelect.appendChild(new Option('PJJ D4', 'PJJ D4'));
                    }

                    updateMajorOptions();
                    updateClassOptions();
                }

                function updateMajorOptions(){
                    const campus = campusSelect.value;
                    const dept = departmentSelect.value;
                    const level = levelSelect.value;

                    majorSelect.innerHTML = '';
                    majorSelect.appendChild(new Option('- Pilih Program Studi -', '', true, true));
                    majorSelect.options[0].disabled = true;

                    let data;
                    
                    if(campus === 'Surabaya' && majors.Surabaya[dept] && majors.Surabaya[dept][level]){
                        data = majors.Surabaya[dept][level];
                    }else if((campus === 'Lamongan' || campus === 'Sumenep') && level === 'D3'){
                        data = majors[campus]['D3'];
                    }else if(campus === 'PJJ' && majors.PJJ[level]){
                        data = majors.PJJ[level];
                    }

                    if(data){
                        data.forEach(m => majorSelect.appendChild(new Option(m, m)));
                    }
                }

                function updateClassOptions(){
                    const level = levelSelect.value;
                    const campus = campusSelect.value;

                    if(level === 'D3' || level === 'PJJ D3' || level === 'PJJ D4'){
                        classDiv.style.display = 'block';
                        classSelect.innerHTML = `
                            <option value="" disabled selected>- Pilih Kelas -</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                        `;
                    }else if(level === 'S.Tr.'){
                        classDiv.style.display = 'block';
                        classSelect.innerHTML = `
                            <option value="" disabled selected>- Pilih Kelas -</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        `;
                    }else{
                        classDiv.style.display = 'none';
                        classSelect.innerHTML = '';
                    }
                }

                toggleDepartmentVisibility();
                
                campusSelect.addEventListener('change', toggleDepartmentVisibility);
                departmentSelect.addEventListener('change', updateLevelOptions);
                levelSelect.addEventListener('change', function(){
                    updateMajorOptions();
                    updateClassOptions();
                });
            });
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
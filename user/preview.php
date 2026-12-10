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
                                    <h5 class="m-b-10">Study Program</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                                    <li class="breadcrumb-item"><a href="javascript: void(0)">Other</a></li>
                                    <li class="breadcrumb-item"><a href="index.php">User</a></li>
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
                                    <h4 class="card-title">User Preview</h4>
                                    <p class="card-subtitle">
                                        Electronic Engineering Polytechnic Institute of Surabaya
                                    </p>
                                </div>
                            </div>
                            <?php
                                include '../connection.php';

                                if(!isset($_SESSION['user_id'])){
                                    header("Location: login.php");
                                    exit;
                                }

                                if(isset($_GET['id']) && is_numeric($_GET['id'])) {
                                    $id = mysqli_real_escape_string($con, $_GET['id']);
                                    $query = mysqli_query($con, "SELECT * FROM user WHERE id = '$id'");
                                    $data = mysqli_fetch_assoc($query);
                                    
                                    if(mysqli_num_rows($query) === 0) {
                                        header("Location: index.php?error=user_not_found");
                                        exit;
                                    }
                                } else {
                                    header("Location: index.php");
                                    exit;
                                }

                                $defaultImage = '../assets/images/user/avatar.jpg';
                                $imagePath = (!empty($data['image'])) ? '../uploads/' . $data['image'] : $defaultImage;

                                if($_SERVER['REQUEST_METHOD'] == 'POST'){
                                    $index      = htmlspecialchars(trim($_POST['index']));
                                    $name       = htmlspecialchars(trim($_POST['name']));
                                    $username   = htmlspecialchars(trim($_POST['username']));
                                    $phone      = htmlspecialchars(trim($_POST['phone']));
                                    $address    = htmlspecialchars(trim($_POST['address']));
                                    $country    = htmlspecialchars(trim($_POST['country']));
                                    $role       = htmlspecialchars(trim($_POST['role']));
                                    $department = htmlspecialchars(trim($_POST['department']));

                                    // $imageName = $data['image']; // default: pakai gambar lama

                                    if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){
                                        $uploadDir = 'uploads/';
                                        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                                        $imageName = uniqid('img_') . '.' . $ext;
                                        $targetPath = $uploadDir . $imageName;

                                        if(!is_dir($uploadDir)){
                                            mkdir($uploadDir, 0755, true);
                                        }

                                        move_uploaded_file($_FILES['image']['tmp_name'], $targetPath);
                                    }

                                    $sql = "UPDATE user SET 
                                                name        = '$name', 
                                                username    = '$username', 
                                                phone       = '$phone', 
                                                address     = '$address', 
                                                country     = '$country',
                                                department  = '$department',
                                                image       = '$imageName'
                                            WHERE id = '$id'";
                                    
                                    if(mysqli_query($con, $sql)){
                                        header("Location: user.php?success=1");
                                        exit;
                                    }else{
                                        echo "<div class='alert alert-danger'>Gagal update data.</div>";
                                    }
                                }
                            ?>
                            <form method="POST" action="user.php" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-3 border-right">
                                        <div class="d-flex flex-column align-items-center text-center">
                                            <!-- <img class="rounded-circle mt-5" width="200px" src="<?= $imagePath ?>"> -->
                                            <div class="position-relative mt-4">
                                                <img id="profile-preview" src="<?= $imagePath ?>" class="rounded-circle" width="200" height="200" style="object-fit: cover;">
                                                <!-- <label for="image-upload" class="position-absolute bottom-0 end-0 bg-white border border-2 d-flex justify-content-center align-items-center" style="cursor: pointer; width: 40px; height: 40px; border-radius: 50%;">
                                                    <i class="bi bi-pencil-fill" style="font-size: 20px;"></i>
                                                </label> -->
                                                <input type="file" id="image-upload" name="image" accept="image/*" style="display: none;">
                                            </div>
                                            <span class="font-weight-bold mt-3"><?= htmlspecialchars($data['name']) ?></span>
                                            <span class="text-black-50"><?= htmlspecialchars($data['email']) ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-5 border-right">
                                        <div class="px-2">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="labels mt-3 mb-2">Nomor Induk</label>
                                                    <input name="name" type="text" class="form-control" value="<?= htmlspecialchars($data['index']) ?>" disabled>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="labels mt-3 mb-2">Username</label>
                                                    <input name="username" type="text" class="form-control" value="<?= htmlspecialchars($data['username']) ?>" disabled>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label class="labels mt-3 mb-2">No. Telepon</label>
                                                    <input name="phone" type="text" class="form-control" value="<?= htmlspecialchars($data['phone']) ?>"disabled>
                                                </div>
                                                <div class="col-md-12 mb-5">
                                                    <label class="labels mt-3 mb-2">Alamat</label>
                                                    <textarea name="address" type="text" class="form-control" disabled><?= htmlspecialchars($data['address']) ?></textarea>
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
                                                <input name="" type="text" class="form-control" value="<?= htmlspecialchars($data['campus']) ?>" disabled>
                                                <!-- <select class="form-control" id="campus" name="campus" disabled>
                                                    <option value="" disabled selected>- Pilih Kampus -</option>
                                                    <option value="Surabaya" <?php echo ($data['campus'] == 'Surabaya' ? 'selected' : ''); ?>>Surabaya (Utama)</option>
                                                    <option value="Lamongan" <?php echo ($data['campus'] == 'Lamongan' ? 'selected' : ''); ?>>PSDKU Lamongan</option>
                                                    <option value="Sumenep" <?php echo ($data['campus'] == 'Sumenep' ? 'selected' : ''); ?>>PSDKU Sumenep</option>
                                                    <option value="PJJ" <?php echo ($data['campus'] == 'PJJ' ? 'selected' : ''); ?>>PJJ</option>
                                                </select> -->
                                            </div>
                                            <div class="col-md-12">
                                                <label class="labels mt-3 mb-2">Departemen</label>
                                                <input name="" type="text" class="form-control" value="<?= htmlspecialchars($data['department']) ?>" disabled>
                                                <!-- <select class="form-control" id="department" name="department" disabled>
                                                    <option value="" disabled selected>- Pilih Departemen -</option>
                                                    <option value="Teknik Elektro" <?php echo ($data['department'] == 'Teknik Elektro' ? 'selected' : ''); ?>>Teknik Elektro</option>
                                                    <option value="Teknik Informatika dan Komputer" <?php echo ($data['department'] == 'Teknik Informatika dan Komputer' ? 'selected' : ''); ?>>Teknik Informatika dan Komputer</option>
                                                    <option value="Teknologi Multimedia Kreatif" <?php echo ($data['department'] == 'Teknologi Multimedia Kreatif' ? 'selected' : ''); ?>>Teknologi Multimedia Kreatif</option>
                                                    <option value="Teknik Mekanika Energi" <?php echo ($data['department'] == 'Teknik Mekanika Energi' ? 'selected' : ''); ?>>Teknik Mekanika Energi</option>
                                                </select> -->
                                            </div>
                                            <!-- <div class="row">
                                                <div class="col-md-4">
                                                    <label class="labels mt-3 mb-2">Jenjang</label>
                                                    <select class="form-control" id="level" name="level" disabled>
                                                        <option value="" disabled selected>- Pilih Jenjang -</option>
                                                        <option value="D3" <?php echo ($data['level'] == 'D3' ? 'selected' : ''); ?>>D3</option>
                                                        <option value="S.Tr." <?php echo ($data['level'] == 'S.Tr.' ? 'selected' : ''); ?>>S.Tr.</option>
                                                        <option value="S.Tr. LJ" <?php echo ($data['level'] == 'S.Tr. LJ' ? 'selected' : ''); ?>>S.Tr. LJ</option>
                                                        <option value="PJJ D4" <?php echo ($data['level'] == 'PJJ D4' ? 'selected' : ''); ?>>PJJ D4</option>
                                                        <option value="PJJ D3" <?php echo ($data['level'] == 'PJJ D3' ? 'selected' : ''); ?>>PJJ D3</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-8">
                                                    <label class="labels mt-3 mb-2">Program Studi</label>
                                                    <select class="form-control" id="major" name="major" disabled>
                                                        <option value="" disabled selected>- Pilih Program Studi -</option>
                                                        <option value="<?= htmlspecialchars($data['major']) ?>"><?= htmlspecialchars($data['major']) ?></option>
                                                    </select>
                                                </div>
                                            </div>          -->
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <label class="labels mt-3 mb-2">Kelas</label>
                                                    <input name="" type="text" class="form-control" value="<?= htmlspecialchars($data['level']) ?> <?= htmlspecialchars($data['major']) ?> <?= htmlspecialchars($data['class']) ?>" disabled>
                                                    <!-- <select class="form-control" id="class" name="class">
                                                        <option value="" disabled selected>- Pilih Jenjang -</option>
                                                        <option value="A" <?php echo ($data['class'] == 'A' ? 'selected' : ''); ?>>A</option>
                                                        <option value="B" <?php echo ($data['class'] == 'B' ? 'selected' : ''); ?>>B</option>
                                                        <option value="C" <?php echo ($data['class'] == 'C' ? 'selected' : ''); ?>>C</option>
                                                        <option value="D" <?php echo ($data['class'] == 'D' ? 'selected' : ''); ?>>D</option>
                                                    </select> -->
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="labels mt-3 mb-2">Tahun Masuk</label>
                                                    <input name="" type="text" class="form-control" value="<?= htmlspecialchars($data['admission']) ?>" disabled>
                                                    <!-- <select class="form-control" id="admission" name="admission" disabled>
                                                        <option value="" disabled selected>- Pilih Tahun Masuk -</option>
                                                        <option value="1" <?php echo ($data['admission'] == '2021' ? 'selected' : ''); ?>>2021</option>
                                                        <option value="2" <?php echo ($data['admission'] == '2022' ? 'selected' : ''); ?>>2022</option>
                                                        <option value="3" <?php echo ($data['admission'] == '2023' ? 'selected' : ''); ?>>2023</option>
                                                        <option value="4" <?php echo ($data['admission'] == '2024' ? 'selected' : ''); ?>>2024</option>
                                                    </select> -->
                                                </div>
                                            </div>         
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="labels mt-3 mb-2">Roles</label>
                                                    <input name="" type="text" class="form-control" value="<?= htmlspecialchars($data['role']) ?>" disabled>
                                                    <!-- <select class="form-control" id="role" name="role" disabled>
                                                        <option value="" disabled selected>- Pilih Role -</option>
                                                        <option value="User" <?php echo ($data['role'] == 'User' ? 'selected' : ''); ?>>User</option>
                                                        <option value="Admin" <?php echo ($data['role'] == 'Admin' ? 'selected' : ''); ?>>Admin</option>
                                                        <option value="Master" <?php echo ($data['role'] == 'Master' ? 'selected' : ''); ?>>Master</option>
                                                    </select> -->
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="labels mt-3 mb-2">Negara</label>
                                                    <input name="" type="text" class="form-control" value="<?= htmlspecialchars($data['country']) ?>" disabled>
                                                    <!-- <select class="form-control" id="country" name="country">
                                                        <option value="" disabled selected>- Pilih Negara -</option>
                                                        <option value="Indonesia" <?php echo ($data['country'] == 'Indonesia' ? 'selected' : ''); ?>>Indonesia</option>
                                                        <option value="Singapura" <?php echo ($data['country'] == 'Singapura' ? 'selected' : ''); ?>>Singapura</option>
                                                        <option value="Malaysia" <?php echo ($data['country'] == 'Malaysia' ? 'selected' : ''); ?>>Malaysia</option>
                                                    </select> -->
                                                </div>
                                            </div>                
                                            <!-- <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
                                                <a href="#!">Forgot password?</a>
                                            </div> -->
                                            <!-- <div class="mt-5"><button class="btn btn-dark profile-button" type="submit">Save Profile</button></div> -->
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
                        <p class="m-0">EEPISubmit - Copyright © <a href="https://codedthemes.com/">Codedthemes</a>.</p>
                    </div>
                </div>
            </div>
        </footer>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                window.addEventListener('DOMContentLoaded', function () {
                    updateLevelOptions();
                    updateMajorOptions();
                    updateClassOptions();
                    // Atau langsung set value-nya lagi jika dibutuhkan:
                    document.getElementById('level').value = '<?php echo $data["level"]; ?>';
                    document.getElementById('class').value = '<?php echo $data["class"]; ?>';
                    document.getElementById('major').value = '<?php echo $data["major"]; ?>';
                });

                const campusSelect      = document.getElementById('campus');
                const departmentSelect  = document.getElementById('department');
                const levelSelect       = document.getElementById('level');
                const majorSelect       = document.getElementById('major');
                const classSelect       = document.getElementById('class');

                const departmentDiv = departmentSelect.closest('.col-md-12');
                const classDiv      = classSelect.closest('.col-md-6');

                const allLevels = [
                    'D3',
                    'S.Tr.',
                    'S.Tr. LJ',
                    'PJJ D3',
                    'PJJ D4'
                ];

                const majors = {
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
                    'PSDKU': {
                        'D3': ['Teknik Informatika', 'Teknologi Multimedia Broadcasting']
                    },
                    'PJJ': {
                        'PJJ D3': ['Teknik Informatika'],
                        'PJJ D4': ['Telekomunikasi']
                    }
                };

                function toggleDepartmentVisibility() {
                    const campus = campusSelect.value;
                    if (campus === 'Surabaya') {
                        departmentDiv.style.display = 'block';
                    } else {
                        departmentDiv.style.display = 'none';
                        departmentSelect.selectedIndex = 0;
                    }
                    updateLevelOptions();
                }

                function updateLevelOptions() {
                    const campus = campusSelect.value;
                    const dept = departmentSelect.value;

                    levelSelect.innerHTML = '';
                    levelSelect.appendChild(new Option('- Pilih Jenjang -', '', true, true));
                    levelSelect.options[0].disabled = true;

                    if (campus === 'Surabaya') {
                        if (dept === 'Teknik Mekanika Energi') {
                            levelSelect.appendChild(new Option('S.Tr.', 'S.Tr.'));
                        } else if (dept === 'Teknologi Multimedia Kreatif') {
                            levelSelect.appendChild(new Option('D3', 'D3'));
                            levelSelect.appendChild(new Option('S.Tr.', 'S.Tr.'));
                        } else {
                            levelSelect.appendChild(new Option('D3', 'D3'));
                            levelSelect.appendChild(new Option('S.Tr.', 'S.Tr.'));
                            levelSelect.appendChild(new Option('S.Tr. LJ', 'S.Tr. LJ'));
                        }
                    } else if (campus === 'Lamongan' || campus === 'Sumenep') {
                        levelSelect.appendChild(new Option('D3', 'D3'));
                    } else if (campus === 'PJJ') {
                        levelSelect.appendChild(new Option('PJJ D3', 'PJJ D3'));
                        levelSelect.appendChild(new Option('PJJ D4', 'PJJ D4'));
                    }

                    updateMajorOptions();
                    updateClassOptions();
                }

                function updateMajorOptions() {
                    const campus = campusSelect.value;
                    const dept = departmentSelect.value;
                    const level = levelSelect.value;

                    majorSelect.innerHTML = '';
                    majorSelect.appendChild(new Option('- Pilih Program Studi -', '', true, true));
                    majorSelect.options[0].disabled = true;

                    let data;

                    if (campus === 'Surabaya' && majors.Surabaya[dept] && majors.Surabaya[dept][level]) {
                        data = majors.Surabaya[dept][level];
                    } else if ((campus === 'Lamongan' || campus === 'Sumenep') && level === 'D3') {
                        data = majors.PSDKU['D3'];
                    } else if (campus === 'PJJ' && majors.PJJ[level]) {
                        data = majors.PJJ[level];
                    }

                    if (data) {
                        data.forEach(m => majorSelect.appendChild(new Option(m, m)));
                    }
                }

                function updateClassOptions() {
                    const level = levelSelect.value;
                    const campus = campusSelect.value;

                    if (level === 'D3' || level === 'PJJ D3' || level === 'PJJ D4') {
                        classDiv.style.display = 'block';
                        classSelect.innerHTML = `
                            <option value="" disabled selected>- Pilih Jenjang -</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                        `;
                    } else if (level === 'S.Tr.') {
                        classDiv.style.display = 'block';
                        classSelect.innerHTML = `
                            <option value="" disabled selected>- Pilih Jenjang -</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        `;
                    } else {
                        classDiv.style.display = 'none';
                        classSelect.innerHTML = '';
                    }
                }

                toggleDepartmentVisibility();
                updateLevelOptions();
                updateMajorOptions();
                updateClassOptions();

                campusSelect.addEventListener('change', function () {
                    toggleDepartmentVisibility();
                });

                departmentSelect.addEventListener('change', function () {
                    updateLevelOptions();
                });

                levelSelect.addEventListener('change', function () {
                    updateMajorOptions();
                    updateClassOptions();
                });
            });
        </script>
    </body>
</html>
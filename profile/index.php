<?php
    session_start();

    if (!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit;
    }

    include '../connection.php';

    $id     = $_SESSION['user_id'];

    $query  = mysqli_query($con, "SELECT * FROM user WHERE id = '$id'");
    $user   = mysqli_fetch_assoc($query);

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $index      = htmlspecialchars(trim($_POST['index'] ?? ''));
        $name       = htmlspecialchars(trim($_POST['name'] ?? ''));
        $username   = htmlspecialchars(trim($_POST['username'] ?? ''));
        $phone      = htmlspecialchars(trim($_POST['phone'] ?? ''));
        $address    = htmlspecialchars(trim($_POST['address'] ?? ''));
        $country    = htmlspecialchars(trim($_POST['country'] ?? ''));
        $department = htmlspecialchars(trim($_POST['department'] ?? ''));

        $imageName = $user['image'];

        if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){
            $uploadDir = '../uploads/';
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = uniqid('img_') . '.' . $ext;
            $targetPath = $uploadDir . $imageName;

            if(!is_dir($uploadDir)){
                mkdir($uploadDir, 0755, true);
            }

            if(!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)){
                $imageName = $user['image']; 
            }
        }

        $sql = "UPDATE user SET 
                    `index`     = ?, 
                    name        = ?, 
                    username    = ?, 
                    phone       = ?, 
                    address     = ?, 
                    country     = ?,
                    department  = ?,
                    image       = ?
                WHERE id        = ?";
        
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "ssssssssi", $index, $name, $username, $phone, $address, $country, $department, $imageName, $id);
        
        if(mysqli_stmt_execute($stmt)){
            mysqli_stmt_close($stmt);
            header("Location: index.php?success=1");
            exit;
        }else{
            echo "<div class='alert alert-danger'>Gagal update data: " . mysqli_error($con) . "</div>";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>User | EEPISubmit</title>
        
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
    <link rel="stylesheet" href="../style.css">
    </head>
    <body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
        <?php 
            include '../components.php'; 
            include '../connection.php';
            
            $id     = $_SESSION['user_id'];
            $query  = mysqli_query($con, "SELECT name, image FROM user WHERE id = '$id'");
            $user   = mysqli_fetch_assoc($query);

            $defaultImage   = '../assets/images/user/avatar.jpg';
            $imagePath      = (!empty($user['image'])) ? '../uploads/' . $user['image'] : $defaultImage;

            if(!isset($_SESSION['user_id'])){
                header("Location: login.php");
                exit;
            }       
        ?>
        <div class="pc-container">
            <div class="pc-content">
                <?php
                    $query  = mysqli_query($con, "SELECT * FROM user WHERE id = '$id'");
                    $user   = mysqli_fetch_assoc($query);    
                ?>
                <div class="page-header">
                    <div class="page-block">
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <div class="page-header-title">
                                    <h5 class="m-b-10">User</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                                    <li class="breadcrumb-item"><a href="javascript: void(0)">Pages</a></li>
                                    <li class="breadcrumb-item" aria-current="page">User</li>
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
                                    <h4 class="card-title">Edit User Data</h4>
                                    <p class="card-subtitle">
                                        Electronic Engineering Polytechnic Institute of Surabaya
                                    </p>
                                </div>
                            </div>
                            <form method="POST" action="" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-3 border-right">
                                        <div class="d-flex flex-column align-items-center text-center">
                                            <div class="position-relative mt-4">
                                                <img id="profile-preview" src="<?= $imagePath ?>" class="rounded-circle" width="200" height="200" style="object-fit: cover;">
                                                <label for="image-upload" class="position-absolute bottom-0 end-0 bg-white border border-2 d-flex justify-content-center align-items-center" style="cursor: pointer; width: 40px; height: 40px; border-radius: 50%;">
                                                    <i class="bi bi-pencil-fill" style="font-size: 20px;"></i>
                                                </label>
                                                <input type="file" id="image-upload" name="image" accept="image/*" style="display: none;">
                                            </div>
                                            <span class="font-weight-bold mt-3"><?= htmlspecialchars($user['name']) ?></span>
                                            <span class="text-black-50"><?= htmlspecialchars($user['email']) ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-5 border-right">
                                        <div class="px-5">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="labels mt-3 mb-2">Nomor Induk</label>
                                                    <input name="index" type="text" class="form-control" value="<?= htmlspecialchars($user['index']) ?>" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="labels mt-3 mb-2">Username</label>
                                                    <input name="username" type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label class="labels mt-3 mb-2">Nama</label>
                                                    <input name="name" type="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="labels mt-3 mb-2">Email</label>
                                                    <input name="email" type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="labels mt-3 mb-2">No. Telepon</label>
                                                    <input name="phone" type="text" class="form-control" value="<?= htmlspecialchars($user['phone']) ?>">
                                                </div>
                                                <div class="col-md-12 mb-5">
                                                    <label class="labels mt-3 mb-2">Alamat</label>
                                                    <input name="address" type="text" class="form-control" value="<?= htmlspecialchars($user['address']) ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="px-5">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h4 class="text-right">Informasi Personal</h4>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="labels mt-3 mb-2">Roles</label>
                                                    <select class="form-control" id="role" name="role" disabled>
                                                        <option value="User" <?php echo ($user['role'] == 'User' ? 'selected' : ''); ?>>User</option>
                                                        <option value="Admin" <?php echo ($user['role'] == 'Admin' ? 'selected' : ''); ?>>Admin</option>
                                                        <option value="Master" <?php echo ($user['role'] == 'Master' ? 'selected' : ''); ?>>Master</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="labels mt-3 mb-2">Negara</label>
                                                    <select class="form-control" id="country" name="country">
                                                        <option value="" disabled selected>-</option>
                                                        <option value="Indonesia" <?php echo ($user['country'] == 'Indonesia' ? 'selected' : ''); ?>>Indonesia</option>
                                                        <option value="Singapura" <?php echo ($user['country'] == 'Singapura' ? 'selected' : ''); ?>>Singapura</option>
                                                        <option value="Malaysia" <?php echo ($user['country'] == 'Malaysia' ? 'selected' : ''); ?>>Malaysia</option>
                                                    </select>
                                                </div>
                                            </div>                
                                            <div class="col-md-12">
                                                <label class="labels mt-3 mb-2">Departemen</label>
                                                <select class="form-control" id="department" name="department" required>
                                                    <option value="" disabled selected>-</option>
                                                    <option value="Teknik Elektro" <?php echo ($user['department'] == 'Teknik Elektro' ? 'selected' : ''); ?>>Teknik Elektro</option>
                                                    <option value="Teknik Informatika dan Komputer" <?php echo ($user['department'] == 'Teknik Informatika dan Komputer' ? 'selected' : ''); ?>>Teknik Informatika dan Komputer</option>
                                                    <option value="Teknologi Multimedia Kreatif" <?php echo ($user['department'] == 'Teknologi Multimedia Kreatif' ? 'selected' : ''); ?>>Teknologi Multimedia Kreatif</option>
                                                    <option value="Teknik Mekanika Energi" <?php echo ($user['department'] == 'Teknik Mekanika Energi' ? 'selected' : ''); ?>>Teknik Mekanika Energi</option>
                                                </select>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
                                                <a href="#!">Forgot password?</a>
                                            </div>
                                            <div class="mt-5"><button class="btn btn-dark profile-button" type="submit">Save Profile</button></div>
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
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            document.getElementById('image-upload').addEventListener('change', function (event){
                const file      = event.target.files[0];
                const preview   = document.getElementById('profile-preview');

                if(file && file.type.startsWith('image/')){
                    const reader = new FileReader();
                    reader.onload = function(e){
                        preview.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        </script>
    </body>
</html>
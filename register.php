<?php
    include '../connection.php';

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $name       = $_POST['name'];
        $username   = $_POST['username'];
        $email      = $_POST['email'];
        $password   = $_POST['password'];
        $role       = 'User';

        $hashed_password = md5($password);

        $sql = "INSERT INTO user (name, username, email, password, role) VALUES ('$name', '$username', '$email', '$hashed_password', '$role')";

        if($con->query($sql) === TRUE){
            header("Location: login.php");
            exit();
        }else{
            echo "Error: " . $sql . "<br>" . $con->error;
        }
    }

    $con->close();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Sign up | EEPISubmit</title>
        
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="Mantis is made using Bootstrap 5 design framework. Download the free admin template & use it for your project.">
        <meta name="keywords" content="Mantis, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template">
        <meta name="author" content="CodedThemes">

        <link rel="icon" href="assets/images/favicon.png" type="image/x-icon"> <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
        <link rel="stylesheet" href="assets/fonts/tabler-icons.min.css" >
        <link rel="stylesheet" href="assets/fonts/feather.css" >
        <link rel="stylesheet" href="assets/fonts/fontawesome.css" >
        <link rel="stylesheet" href="assets/fonts/material.css" >
        <link rel="stylesheet" href="assets/css/style.css" id="main-style-link" >
        <link rel="stylesheet" href="assets/css/style-preset.css" >
    </head>
    <body>
        <div class="loader-bg">
            <div class="loader-track">
                <div class="loader-fill"></div>
            </div>
        </div>
  
        <div class="auth-main">
            <div class="auth-wrapper v3">
                <div class="auth-form">
                    <div class="auth-header">
                        <a href=""><img src="assets/images/logo-pens.png" alt="img" width="100"></a>
                    </div>
                    <div class="card my-5">
                        <form method="post" action="register.php">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-end mb-4">
                                    <h3 class="mb-0"><b>Sign up</b></h3>
                                    <a href="login.php" class="link-primary">Already have an account?</a>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" placeholder="Name" name="name" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control" placeholder="Username" name="username" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Email*</label>
                                    <input type="email" class="form-control" placeholder="Email" name="email" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" class="form-control" placeholder="Password" name="password" required>
                                </div>
                                <p class="mt-4 text-sm text-muted">By Signing up, you agree to our <a href="" class="text-primary"> Terms of Service </a> and <a href="" class="text-primary"> Privacy Policy</a></p>
                                <div class="d-grid mt-3">
                                    <button type="submit" class="btn btn-primary">Create Account</button>
                                </div>    
                            </div>
                        </form>
                    </div>
                    <div class="auth-footer row">
                        <div class="col my-1">
                            <p class="m-0">Copyright © <a href="https://codedthemes.com/">Codedthemes</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="assets/js/plugins/popper.min.js"></script>
        <script src="assets/js/plugins/simplebar.min.js"></script>
        <script src="assets/js/plugins/bootstrap.min.js"></script>
        <script src="assets/js/fonts/custom-font.js"></script>
        <script src="assets/js/pcoded.js"></script>
        <script src="assets/js/plugins/feather.min.js"></script>

        <script>layout_change('light');</script>
        <script>change_box_container('false');</script>
        <script>layout_rtl_change('false');</script>
        <script>preset_change("preset-1");</script>
        <script>font_change("Public-Sans");</script>
    </body>
</html>

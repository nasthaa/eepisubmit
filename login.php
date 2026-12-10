<?php
    include '../connection.php'; 

    session_start();

    $error_message = "";
    $old_username = "";

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $username   = $_POST['username'];
        $password   = $_POST['password'];
        
        $old_username = htmlspecialchars($username);

        $hashed_password = md5($password);

        $sql = "SELECT * FROM user WHERE username = '$username' AND password = '$hashed_password'";

        $result = $con->query($sql);

        if($result->num_rows > 0){
            $user   = $result->fetch_assoc();
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['username']   = $user['username'];
            $_SESSION['name']       = $user['name'];

            header("Location: dashboard/index.php");
            exit();
        }else{
            $error_message = "Invalid username or password. Please check your credentials and try again.";
        }
    }

    $con->close();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Login | EEPISubmit</title>
        
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="Mantis is made using Bootstrap 5 design framework. Download the free admin template & use it for your project.">
        <meta name="keywords" content="Mantis, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template">
        <meta name="author" content="CodedThemes">
        
        <link rel="icon" href="assets/images/favicon.png" type="image/x-icon">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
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
                        <form method="post" action="login.php">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-end mb-4">
                                    <h3 class="mb-0"><b>Login</b></h3>
                                    <a href="register.php" class="link-primary">Don't have an account?</a>
                                </div>
                                
                                <?php if(!empty($error_message)): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="feather icon-alert-triangle me-2"></i>
                                    <strong>Login Failed!</strong> <?= $error_message ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php endif; ?>
                                
                                <div class="form-group mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control <?= !empty($error_message) ? 'is-invalid' : '' ?>" 
                                           placeholder="Username" name="username" value="<?= $old_username ?>" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" class="form-control <?= !empty($error_message) ? 'is-invalid' : '' ?>" 
                                           placeholder="Password" name="password" required>
                                </div>
                                <div class="d-flex mt-1 justify-content-between">
                                    <div class="form-check">
                                        <input class="form-check-input input-primary" type="checkbox" id="customCheckc1" checked="">
                                        <label class="form-check-label text-muted" for="customCheckc1">Keep me sign in</label>
                                    </div>
                                    <h5 class="text-secondary f-w-400">Forgot Password?</h5>
                                </div>
                                <div class="d-grid mt-4">
                                    <button type="submit" class="btn btn-primary">Login</button>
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

        <?php if(!empty($error_message)): ?>
            <script>
                setTimeout(function(){
                    var alert = document.querySelector('.alert');
                    if(alert){
                        var bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                }, 5000);
            </script>
        <?php endif; ?>
    </body>
</html>
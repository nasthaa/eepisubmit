<?php
    include '../connection.php';

    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit;
    }

    $id     = $_SESSION['user_id'];
    $query  = mysqli_query($con, "SELECT role FROM user WHERE id = '$id'");
    $user   = mysqli_fetch_assoc($query);

    $allowed_pages = [
        'Master'    => ['dashboard', 'students', 'studprog', 'study', 'task', 'assignments', 'user', 'profile'],
        'Admin'     => ['dashboard', 'assignments', 'task', 'profile'],
        'User'      => ['dashboard', 'assignments', 'profile']
    ];

    $current_page   = basename($_SERVER['PHP_SELF'], '.php');
    $current_dir    = basename(dirname($_SERVER['PHP_SELF']));

    $role = ucfirst(strtolower($user['role'] ?? ''));
    $allowed = $allowed_pages[$role] ?? [];

    if (!in_array($current_dir, $allowed) && !in_array($current_page, $allowed)){
        header("HTTP/1.1 403 Forbidden");
        die("You don't have permission to access this page.");
    }
?>
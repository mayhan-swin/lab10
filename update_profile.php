<?php
session_start();
require_once "settings.php";
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$conn = mysqli_connect($host, $user, $pwd, $database);
if (!$conn) { die("Database connection failed"); }
$action = $_POST['action'];
$current_username = $_SESSION['username'];

//Update Email
if ($action == "email") {
    $email = trim($_POST['email']);
    $query = "UPDATE user SET email = ? WHERE username = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $email, $current_username);
    mysqli_stmt_execute($stmt);

    mysqli_close($conn);
    header("Location: profile.php?msg=Email updated successfully");
    exit();
}

//Update password
if($action == "password"){
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);
    if ($new_password !== $confirm_password) {
        mysqli_close($conn);
        header("Location: profile.php?error=Passwords do not match");
        exit();
    }
    //no hash, plain text, hash me dizzy
    $query = "UPDATE user SET password = ? WHERE username = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $new_password, $current_username);
    mysqli_stmt_execute($stmt);
    mysqli_close($conn);
    header("Location: profile.php?msg=Password updated successfully");
    exit();
}
?>
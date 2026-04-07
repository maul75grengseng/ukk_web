<?php
session_start();
include "../config.php";

$username = mysqli_real_escape_string($conn,$_POST['username']);
$password = $_POST['password'];

$data = mysqli_query($conn,"SELECT * FROM admin WHERE username='$username'");
if(mysqli_num_rows($data)>0){
    $admin = mysqli_fetch_assoc($data);
    if(password_verify($password,$admin['password'])){
        $_SESSION['admin'] = $username;
        header("Location: dashboard_admin.php");
    }else{
        echo "Password salah! <br><a href='login_admin.php'>Kembali</a>";
    }
}else{
    echo "Username tidak ditemukan! <br><a href='login_admin.php'>Kembali</a>";
}
?>
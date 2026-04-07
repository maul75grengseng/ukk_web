<?php
include "../config.php";

// Username admin
$username = "admin";

// Password baru
$password_baru = "admin123"; // ganti kalau mau password lain
$hash = password_hash($password_baru, PASSWORD_DEFAULT);

$sql = "UPDATE admin SET password='$hash' WHERE username='$username'";
if(mysqli_query($conn,$sql)){
    echo "Password admin berhasil di-reset! Username: $username | Password baru: $password_baru";
}else{
    echo "Terjadi kesalahan: ".mysqli_error($conn);
}
?>
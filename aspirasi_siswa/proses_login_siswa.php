<?php
session_start();
include "config.php";

$nis = mysqli_real_escape_string($conn,$_POST['nis']);
$data = mysqli_query($conn,"SELECT * FROM siswa WHERE nis='$nis'");
if(mysqli_num_rows($data) > 0){
    $_SESSION['nis'] = $nis;
    header("Location: dashboard_siswa.php");
}else{
    echo "NIS tidak ditemukan! <br><a href='login_siswa.php'>Kembali</a>";
}
?>
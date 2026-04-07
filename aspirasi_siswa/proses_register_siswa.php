<?php
include "config.php";

$nis = mysqli_real_escape_string($conn, $_POST['nis']);
$kelas = mysqli_real_escape_string($conn, $_POST['kelas']);

// Cek apakah NIS sudah terdaftar
$cek = mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$nis'");
if(mysqli_num_rows($cek) > 0){
    echo "NIS sudah terdaftar! <br><a href='register_siswa.php'>Kembali</a>";
    exit;
}

// Insert ke tabel siswa
$sql = "INSERT INTO siswa (nis, kelas) VALUES ('$nis', '$kelas')";
if(mysqli_query($conn,$sql)){
    echo "<div class='alert alert-success'>Registrasi berhasil! Silakan login.</div>";
    echo "<a href='login_siswa.php' class='btn btn-primary'>Login</a>";
}else{
    echo "Terjadi kesalahan: ".mysqli_error($conn);
}
?>
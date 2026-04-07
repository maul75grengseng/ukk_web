<?php
session_start();
include "../config.php";

// Pastikan admin login
if(!isset($_SESSION['admin'])){
    header("Location: login_admin.php");
    exit;
}

// Ambil data dari form
$id_aspirasi = intval($_POST['id_aspirasi'] ?? 0);
$status = mysqli_real_escape_string($conn, $_POST['status'] ?? '');
$feedback = mysqli_real_escape_string($conn, $_POST['feedback'] ?? '');

// Update database jika data valid
if($id_aspirasi > 0 && $status != ''){
    mysqli_query($conn, "UPDATE aspirasi SET status='$status', feedback='$feedback' WHERE id_aspirasi='$id_aspirasi'");
}

// Redirect kembali ke dashboard admin
header("Location: dashboard_admin.php");
exit;
?>
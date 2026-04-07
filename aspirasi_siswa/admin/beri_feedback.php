<?php
session_start();
include "../config.php";
if(!isset($_SESSION['admin'])) header("Location: login_admin.php");

$id_aspirasi = intval($_POST['id_aspirasi']);
$status = mysqli_real_escape_string($conn,$_POST['status']);
$feedback = mysqli_real_escape_string($conn,$_POST['feedback']);

mysqli_query($conn,"UPDATE aspirasi SET status='$status', feedback='$feedback' WHERE id_aspirasi='$id_aspirasi'");
header("Location: dashboard_admin.php");
?>
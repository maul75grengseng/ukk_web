<?php
include "config.php"; 
session_start();
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nis = mysqli_real_escape_string($conn,$_POST['nis']);
    $data = mysqli_query($conn,"SELECT * FROM siswa WHERE nis='$nis'");
    if(mysqli_num_rows($data) > 0){
        $_SESSION['nis'] = $nis;
        header("Location: dashboard_siswa.php");
        exit;
    } else {
        $error = "NIS tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login Siswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card mx-auto shadow-sm" style="max-width: 400px;">
        <div class="card-header bg-primary text-white text-center">Login Siswa</div>
        <div class="card-body">
            <?php if($error != ''){ ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php } ?>
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">NIS</label>
                    <input type="text" name="nis" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Login</button>
            </form>
            <div class="text-center mt-3">
                <a href="register_siswa.php">Belum punya NIS? Daftar disini</a>
            </div>
            <a href="index.php" class="btn btn-secondary w-100 mt-2">Kembali</a>
        </div>
    </div>
</div>
</body>
</html>
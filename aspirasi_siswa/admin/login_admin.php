<?php 
include "../config.php"; 
session_start();

// Variabel pesan error
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = $_POST['password'];

    $data = mysqli_query($conn,"SELECT * FROM admin WHERE username='$username'");
    if(mysqli_num_rows($data) > 0){
        $admin = mysqli_fetch_assoc($data);
        if(password_verify($password,$admin['password'])){
            $_SESSION['admin'] = $username;
            header("Location: dashboard_admin.php");
            exit;
        }else{
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card mx-auto shadow-sm" style="max-width:400px;">
        <div class="card-header bg-success text-white text-center">Login Admin</div>
        <div class="card-body">
            <?php if($error != ''){ ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php } ?>
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Login</button>
            </form>
            <a href="../index.php" class="btn btn-secondary w-100 mt-2">Kembali</a>
        </div>
    </div>
</div>
</body>
</html>
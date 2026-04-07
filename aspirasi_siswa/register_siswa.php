<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Registrasi Siswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card mx-auto shadow-sm" style="max-width: 400px;">
        <div class="card-header bg-primary text-white text-center">
            Registrasi Siswa
        </div>
        <div class="card-body">
            <form action="proses_register_siswa.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">NIS</label>
                    <input type="text" name="nis" class="form-control" placeholder="Masukkan NIS" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <input type="text" name="kelas" class="form-control" placeholder="Masukkan kelas" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Daftar</button>
            </form>
            <a href="login_siswa.php" class="btn btn-secondary w-100 mt-2">Login</a>
        </div>
    </div>
</div>
</body>
</html>
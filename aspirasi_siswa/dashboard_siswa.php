<?php
session_start();
include "config.php";
if(!isset($_SESSION['nis'])) header("Location: login_siswa.php");

$nis = $_SESSION['nis'];
$data = mysqli_query($conn,"
SELECT p.id_pelaporan,k.ket_kategori,p.lokasi,p.ket AS laporan,a.status,a.feedback
FROM pelaporan p
JOIN kategori k ON p.id_kategori = k.id_kategori
JOIN aspirasi a ON p.id_pelaporan = a.id_pelaporan
WHERE p.nis='$nis'
ORDER BY p.id_pelaporan DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard Siswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
<h2 class="mb-4">Selamat Datang, NIS: <?php echo $nis;?></h2>
<a href="kirim_aspirasi.php" class="btn btn-primary mb-3">Kirim Aspirasi</a>
<a href="logout.php" class="btn btn-danger mb-3">Logout</a>

<table class="table table-striped table-bordered">
<thead class="table-dark">
<tr>
<th>Kategori</th>
<th>Lokasi</th>
<th>Laporan</th>
<th>Status</th>
<th>Feedback</th>
</tr>
</thead>
<tbody>
<?php while($row=mysqli_fetch_assoc($data)){
$badge='secondary';
if($row['status']=='Pending') $badge='warning';
elseif($row['status']=='Diproses') $badge='primary';
elseif($row['status']=='Selesai') $badge='success';
?>
<tr>
<td><?php echo $row['ket_kategori'];?></td>
<td><?php echo $row['lokasi'];?></td>
<td><?php echo $row['laporan'];?></td>
<td><span class="badge bg-<?php echo $badge;?>"><?php echo $row['status'];?></span></td>
<td><?php echo $row['feedback'];?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</body>
</html>
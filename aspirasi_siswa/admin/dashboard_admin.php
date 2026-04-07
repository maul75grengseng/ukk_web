<?php
session_start();
include "../config.php";
if(!isset($_SESSION['admin'])) header("Location: login_admin.php");

$result = mysqli_query($conn,"SELECT a.id_aspirasi,p.id_pelaporan,s.nis,s.kelas,k.ket_kategori,p.lokasi,p.ket AS laporan,a.status,a.feedback
FROM aspirasi a
JOIN pelaporan p ON a.id_pelaporan=p.id_pelaporan
JOIN siswa s ON p.nis=s.nis
JOIN kategori k ON p.id_kategori=k.id_kategori
ORDER BY a.id_aspirasi DESC");
?>

<!DOCTYPE html>
<html lang="en">
    <form action="beri_feedback_proses.php" method="POST">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
<h2 class="mb-4">Dashboard Admin</h2>
<a href="logout_admin.php" class="btn btn-danger mb-3">Logout</a>

<table class="table table-hover table-bordered">
<thead class="table-dark">
<tr>
<th>ID</th><th>NIS</th><th>Kelas</th><th>Kategori</th>
<th>Lokasi</th><th>Laporan</th><th>Status</th><th>Feedback</th><th>Aksi</th>
</tr>
</thead>
<tbody>
<?php while($row=mysqli_fetch_assoc($result)){
$badge='secondary';
if($row['status']=='Pending') $badge='warning';
elseif($row['status']=='Diproses') $badge='primary';
elseif($row['status']=='Selesai') $badge='success';
?>
<tr>
<td><?php echo $row['id_aspirasi'];?></td>
<td><?php echo $row['nis'];?></td>
<td><?php echo $row['kelas'];?></td>
<td><?php echo $row['ket_kategori'];?></td>
<td><?php echo $row['lokasi'];?></td>
<td><?php echo $row['laporan'];?></td>
<td><span class="badge bg-<?php echo $badge;?>"><?php echo $row['status'];?></span></td>
<td><?php echo $row['feedback'];?></td>
<td>
<!-- Button trigger modal -->
<button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#feedbackModal<?php echo $row['id_aspirasi'];?>">Feedback</button>

<!-- Modal -->
<div class="modal fade" id="feedbackModal<?php echo $row['id_aspirasi'];?>" tabindex="-1" aria-labelledby="modalLabel<?php echo $row['id_aspirasi'];?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
    <form action="beri_feedback_proses.php" method="POST">
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel<?php echo $row['id_aspirasi'];?>">Beri Feedback</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id_aspirasi" value="<?php echo $row['id_aspirasi'];?>">
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-select" required>
                <option value="Pending" <?php if($row['status']=='Pending') echo 'selected';?>>Pending</option>
                <option value="Diproses" <?php if($row['status']=='Diproses') echo 'selected';?>>Diproses</option>
                <option value="Selesai" <?php if($row['status']=='Selesai') echo 'selected';?>>Selesai</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Feedback</label>
            <textarea name="feedback" class="form-control" required><?php echo $row['feedback'];?></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
    </div>
  </div>
</div>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

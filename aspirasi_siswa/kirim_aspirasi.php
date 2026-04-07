<?php
session_start();
include "config.php";

if(!isset($_SESSION['nis'])){
    header("Location: login_siswa.php");
    exit;
}

$notif = "";

// PROSES KIRIM ASPIRASI (JIKA FORM DISUBMIT)
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nis = mysqli_real_escape_string($conn,$_SESSION['nis']);
    $id_kategori = $_POST['id_kategori'];
    $kategori_lain = mysqli_real_escape_string($conn,$_POST['kategori_lain'] ?? '');
    $lokasi = mysqli_real_escape_string($conn,$_POST['lokasi']);
    $ket = mysqli_real_escape_string($conn,$_POST['ket']);

    // jika pilih kategori lainnya
    if($id_kategori === "Lainnya" && !empty($kategori_lain)){
        mysqli_query($conn,"INSERT INTO kategori (ket_kategori) VALUES ('$kategori_lain')");
        $id_kategori = mysqli_insert_id($conn);
    }

    // simpan ke pelaporan
    mysqli_query($conn,"INSERT INTO pelaporan (nis,id_kategori,lokasi,ket) VALUES ('$nis','$id_kategori','$lokasi','$ket')");
    $id_pelaporan = mysqli_insert_id($conn);

    // simpan ke aspirasi
    mysqli_query($conn,"INSERT INTO aspirasi (id_pelaporan,id_kategori,status,feedback) VALUES ('$id_pelaporan','$id_kategori','Pending','')");

    $notif = "Aspirasi berhasil dikirim!";
}

// ambil kategori
$kategori = mysqli_query($conn,"SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Kirim Aspirasi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script>
function toggleLainnya(val){
    let div = document.getElementById("lainnya");
    if(val === "Lainnya") div.style.display="block";
    else div.style.display="none";
}
</script>
</head>
<body class="bg-light">
<div class="container py-5">

<div class="card shadow">
<div class="card-header bg-primary text-white">
    <h4>Kirim Aspirasi</h4>
</div>

<div class="card-body">

<?php if($notif != ""){ ?>
    <div class="alert alert-success"><?php echo $notif; ?></div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label>NIS</label>
<input type="text" class="form-control" value="<?php echo $_SESSION['nis']; ?>" disabled>
</div>

<div class="mb-3">
<label>Kategori</label>
<select name="id_kategori" class="form-select" onchange="toggleLainnya(this.value)" required>
<option value="">-- Pilih Kategori --</option>
<?php while($row=mysqli_fetch_assoc($kategori)){ ?>
<option value="<?php echo $row['id_kategori']; ?>"><?php echo $row['ket_kategori']; ?></option>
<?php } ?>
<option value="Lainnya">Lainnya</option>
</select>
</div>

<div class="mb-3" id="lainnya" style="display:none;">
<label>Kategori Lainnya</label>
<input type="text" name="kategori_lain" class="form-control">
</div>

<div class="mb-3">
<label>Lokasi</label>
<input type="text" name="lokasi" class="form-control" required>
</div>

<div class="mb-3">
<label>Keterangan</label>
<textarea name="ket" class="form-control" required></textarea>
</div>

<button class="btn btn-success">Kirim Aspirasi</button>
<a href="dashboard_siswa.php" class="btn btn-secondary">Kembali</a>

</form>

</div>
</div>
</div>
</body>
</html>
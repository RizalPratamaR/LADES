<?php
include '../php/koneksi.php';
/** @var mysqli $conn */

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM saran WHERE id_saran='$id'");
$data = mysqli_fetch_assoc($result);

if(!$data){
    die("Data saran tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Saran | LADES</title>

<link rel="stylesheet" href="../css/admin.css">

</head>

<body>

<div class="container">

<div class="page-header">

<a href="admin_saran.php" class="btn-back">
← Kembali
</a>

<h1>Detail Saran</h1>

<p>
Kelola status dan tanggapan saran masyarakat.
</p>

</div>

<form action="../php/update_saran.php" method="POST">

<input
type="hidden"
name="id_saran"
value="<?= $data['id_saran']; ?>">

<!-- Informasi Pengirim -->

<div class="card">

<h2>👤 Informasi Pengirim</h2>

<div class="info-grid">

<div class="info-item">

<label>Nama Pengirim</label>

<p><?= htmlspecialchars($data['namaPengirim']); ?></p>

</div>

<div class="info-item">

<label>No HP</label>

<p><?= htmlspecialchars($data['noHp']); ?></p>

</div>

<div class="info-item">

<label>Alamat</label>

<p><?= htmlspecialchars($data['alamat']); ?></p>

</div>

<div class="info-item">

<label>Tanggal</label>

<p><?= htmlspecialchars($data['tanggal']); ?></p>

</div>

</div>

</div>

<!-- Isi Saran -->

<div class="card">

<h2>💬 Isi Saran</h2>

<p class="isi-laporan">
<?= nl2br(htmlspecialchars($data['isiSaran'])); ?>
</p>

</div>

<!-- Tindakan Admin -->

<div class="card">

<h2>⚙️ Tindakan Admin</h2>

<div class="form-group">

<label>Status</label>

<select name="status">

<?php

$statusList = [
"Belum Ditanggapi",
"Dipertimbangkan",
"Diterima",
"Ditolak"
];

foreach($statusList as $status){

$selected = ($data['status']==$status) ? "selected" : "";

echo "<option value='$status' $selected>$status</option>";

}

?>

</select>

</div>

<div class="form-group">

<label>Tanggapan</label>

<textarea
name="tanggapan"
placeholder="Masukkan tanggapan admin..."><?= htmlspecialchars($data['tanggapan']); ?></textarea>

</div>

<div class="form-actions">

<button
type="submit"
class="btn-simpan">

💾 Simpan Perubahan

</button>

<a
href="admin_saran.php"
class="btn-batal">

← Kembali

</a>

</div>

</div>

</form>

</div>

</body>
</html>
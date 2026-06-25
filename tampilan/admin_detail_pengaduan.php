<?php
include '../php/koneksi.php';
/** @var mysqli $conn */

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM pengaduan WHERE id_pengaduan='$id'");

$data = mysqli_fetch_assoc($result);

if(!$data){
    die("Data tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Detail Pengaduan | LADES</title>

<link rel="stylesheet" href="../css/admin.css">

</head>

<body>

<div class="container">

<div class="page-header">

<a href="admin_pengaduan.php" class="btn-back">
← Kembali
</a>

<h1>Detail Pengaduan</h1>

<p>
Kelola status dan tanggapan laporan masyarakat.
</p>

</div>

<form action="../php/update_pengaduan.php"
method="POST"
enctype="multipart/form-data">

<input
type="hidden"
name="id_pengaduan"
value="<?= $data['id_pengaduan']; ?>">

<!-- =========================
     INFORMASI PELAPOR
========================= -->

<div class="card">

<h2>👤 Informasi Pelapor</h2>

<div class="info-grid">

<div class="info-item">

<label>Nama Pelapor</label>

<p><?= htmlspecialchars($data['namaPelapor']); ?></p>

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

<label>Lokasi Kejadian</label>

<p><?= htmlspecialchars($data['lokasiKejadian']); ?></p>

</div>

<div class="info-item">

<label>Tanggal Kejadian</label>

<p><?= htmlspecialchars($data['tanggalKejadian']); ?></p>

</div>

<div class="info-item">

<label>Status Saat Ini</label>

<p>

<?php

if($data['status']=="Belum Ditanggapi"){

echo "<span class='status belum'>Belum Ditanggapi</span>";

}elseif($data['status']=="Valid"){

echo "<span class='status valid'>Valid</span>";

}elseif($data['status']=="Tidak Valid"){

echo "<span class='status tidak-valid'>Tidak Valid</span>";

}elseif($data['status']=="Proses"){

echo "<span class='status proses'>Proses</span>";

}elseif($data['status']=="Pengerjaan"){

echo "<span class='status proses'>Pengerjaan</span>";

}else{

echo "<span class='status selesai'>Selesai</span>";

}

?>

</p>

</div>

</div>

</div>

<!-- =========================
     ISI LAPORAN
========================= -->

<div class="card">

<h2>📝 Isi Laporan</h2>

<p class="isi-laporan">

<?= nl2br(htmlspecialchars($data['isiLaporan'])); ?>

</p>

</div>

<!-- =========================
     FOTO BUKTI
========================= -->

<div class="card">

<h2>📷 Foto Bukti</h2>

<?php if(!empty($data['gambar'])){ ?>

<img
src="../<?= htmlspecialchars($data['gambar']); ?>"
class="img-preview"
alt="Foto Bukti">

<?php }else{ ?>

<p>Tidak ada gambar.</p>

<?php } ?>

<br><br>

<label>Ganti Foto (Opsional)</label>

<input
type="file"
name="foto"
accept="image/*">

</div>

<!-- =========================
     TINDAKAN ADMIN
========================= -->

<div class="card">

    <h2>⚙️ Tindakan Admin</h2>

    <div class="form-group">

        <label>Status</label>

        <select name="status">

            <?php

            $statusList = [
                "Belum Ditanggapi",
                "Valid",
                "Tidak Valid",
                "Proses",
                "Pengerjaan",
                "Selesai"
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
        href="admin_pengaduan.php"
        class="btn-batal">

            ← Kembali

        </a>

    </div>

</div>

</form>

</div>

</body>

</html>
<?php
include 'koneksi.php';
$id = $_POST['id_pengaduan'];
$status = $_POST['status'];
$tanggapan = $_POST['tanggapan'];

if ($_FILES['foto']['name'] != "") {
  $namaFile = $_FILES['foto']['name'];
  $tmpFile = $_FILES['foto']['tmp_name'];
  $folder = "uploadAdmin/";
  if (!is_dir($folder)) mkdir($folder, 0777, true);
  $pathFile = $folder . uniqid() . "_" . basename($namaFile);
  move_uploaded_file($tmpFile, $pathFile);

  $query = "UPDATE pengaduan SET status='$status', tanggapan='$tanggapan', gambar='$pathFile' WHERE id_pengaduan='$id'";
} else {
  $query = "UPDATE pengaduan SET status='$status', tanggapan='$tanggapan' WHERE id_pengaduan='$id'";
}

if (mysqli_query($conn, $query)) {
  echo "<script>alert('Data berhasil diperbarui');window.location.href='../tampilan/admin_pengaduan.php';</script>";
} else {
  echo "Error: " . mysqli_error($conn);
}
?>
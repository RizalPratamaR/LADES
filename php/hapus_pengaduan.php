,,<?php
include 'koneksi.php';
/** @var mysqli $conn */

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM pengaduan WHERE id_pengaduan='$id'");
echo "<script>alert('Data berhasil dihapus');window.location.href='../tampilan/admin_pengaduan.php';</script>";
?>
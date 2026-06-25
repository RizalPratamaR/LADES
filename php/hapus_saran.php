<?php
// Koneksi Database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pengaduan";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM saran WHERE id_saran='$id'");

echo "<script>
        alert('Data saran berhasil dihapus!');
        window.location.href='../tampilan/admin_saran.php';
      </script>";

mysqli_close($conn);
?>
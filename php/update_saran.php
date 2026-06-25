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

// Ambil data dari form
$id         = mysqli_real_escape_string($conn, $_POST['id_saran']);
$status     = mysqli_real_escape_string($conn, $_POST['status']);
$tanggapan  = mysqli_real_escape_string($conn, $_POST['tanggapan']);

// Update data
$query = "UPDATE saran
          SET
          status = '$status',
          tanggapan = '$tanggapan'
          WHERE id_saran = '$id'";

if (mysqli_query($conn, $query)) {

    echo "<script>
            alert('Data saran berhasil diperbarui!');
            window.location.href='../tampilan/admin_saran.php';
          </script>";

} else {

    echo "<script>
            alert('Gagal memperbarui data!');
            window.history.back();
          </script>";

}

mysqli_close($conn);
?>
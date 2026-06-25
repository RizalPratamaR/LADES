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

// Mengambil data dari form
$nama    = mysqli_real_escape_string($conn, $_POST['nama']);
$nohp    = mysqli_real_escape_string($conn, $_POST['nohp']);
$alamat  = mysqli_real_escape_string($conn, $_POST['alamat']);
$saran   = mysqli_real_escape_string($conn, $_POST['saran']);

$tanggal = date("Y-m-d H:i:s");
$status = "Belum Ditanggapi";
$tanggapan = "";

// Simpan ke database
$query = "INSERT INTO saran
(namaPengirim, noHp, alamat, isiSaran, tanggal, status, tanggapan)
VALUES
('$nama', '$nohp', '$alamat', '$saran', '$tanggal', '$status', '$tanggapan')";

if (mysqli_query($conn, $query)) {

    echo "<script>
            alert('Terima kasih! Saran Anda berhasil dikirim.');
            window.location.href='../tampilan/home.html';
          </script>";

} else {

    echo "<script>
            alert('Gagal menyimpan saran!');
            window.history.back();
          </script>";

}

mysqli_close($conn);
?>
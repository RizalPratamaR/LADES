<?php
// --- Koneksi ke database ---
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pengaduan";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// --- Ambil data dari form ---
$nama     = mysqli_real_escape_string($conn, $_POST['nama']);
$nohp     = mysqli_real_escape_string($conn, $_POST['nohp']);
$alamat   = mysqli_real_escape_string($conn, $_POST['alamat']);
$laporan  = mysqli_real_escape_string($conn, $_POST['laporan']);
$lokasi   = mysqli_real_escape_string($conn, $_POST['lokasi']);
$tanggalKejadian = date("Y-m-d H:i:s");
$status   = "Belum Ditanggapi";

// --- Proses upload gambar ---
$namaFile = $_FILES['foto']['name'];
$tmpFile  = $_FILES['foto']['tmp_name'];
$folder = "../uploadPengguna/";

if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

$namaBaru = uniqid() . "_" . basename($namaFile);

$pathUpload = $folder . $namaBaru;

$pathDatabase = "uploadPengguna/" . $namaBaru;

if (move_uploaded_file($tmpFile, $pathUpload)) {
    // --- Simpan ke database ---
    $query = "INSERT INTO pengaduan (namaPelapor, noHp, alamat, isiLaporan, lokasiKejadian, gambar, tanggalKejadian, status, tanggapan)
              VALUES ('$nama', '$nohp', '$alamat', '$laporan', '$lokasi', '$pathDatabase', '$tanggalKejadian', '$status', NULL)";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Pengaduan berhasil disimpan!');
                window.location.href='../tampilan/pengaduan.html';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menyimpan data: " . mysqli_error($conn) . "');
                window.history.back();
              </script>";
    }
} else {
    echo "<script>
            alert('Gagal mengupload foto.');
            window.history.back();
          </script>";
}

mysqli_close($conn);
?>
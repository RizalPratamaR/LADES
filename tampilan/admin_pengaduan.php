<?php
include '../php/koneksi.php'; // file koneksi ke database
/** @var mysqli $conn */

$filter = isset($_GET['status']) ? $_GET['status'] : '';
$query = "SELECT * FROM pengaduan";
if ($filter != '') {
  $query .= " WHERE status='$filter'";
}
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Halaman Pengaduan | LADES</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="dashboard-body">

  <aside class="sidebar">
    <div class="sidebar-header">
      <img src="../image/LogoDesa.jpg" class="logo">
      <h2>LADES</h2>
    </div>
    <nav class="menu">
      <a href="admin.php">Dashboard</a>
      <a href="admin_pengaduan.php" class="active">Pengaduan</a>
      <a href="admin_saran.php">Saran</a>
    </nav>
    <button class="logout-btn">Logout</button>
  </aside>

  <main class="main-content">
    <header class="page-header">
      <h1>Data Pengaduan</h1> 
    </header>

    <section class="dashboard-section">
      <form method="get" style="margin-bottom: 10px;">
        <label for="filter-status" class="filter-label">Filter Berdasarkan Status:</label>
        <select id="filter-status" name="status" class="filter-select" onchange="this.form.submit()">
          <option value="">Semua</option>
          <option <?= $filter=='Belum Ditanggapi'?'selected':'' ?>>Belum Ditanggapi</option>
          <option <?= $filter=='Valid'?'selected':'' ?>>Valid</option>
          <option <?= $filter=='Tidak Valid'?'selected':'' ?>>Tidak Valid</option>
          <option <?= $filter=='Proses'?'selected':'' ?>>Proses</option>
          <option <?= $filter=='Pengerjaan'?'selected':'' ?>>Pengerjaan</option>
          <option <?= $filter=='Selesai'?'selected':'' ?>>Selesai</option>
        </select>
      </form>

      <table class="table-pengaduan">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Pelapor</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Isi Laporan</th>
            <th>Lokasi</th>
            <th>Gambar</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Tanggapan</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>$no</td>
                    <td>{$row['namaPelapor']}</td>
                    <td>{$row['noHp']}</td>
                    <td>{$row['alamat']}</td>
                    <td>{$row['isiLaporan']}</td>
                    <td>{$row['lokasiKejadian']}</td>
                    <td><img src='../php/{$row['gambar']}' class='img-mini'></td>
                    <td>{$row['tanggalKejadian']}</td>
                    <td>{$row['status']}</td>
                    <td>{$row['tanggapan']}</td>
                    <td style='display:flex; gap:5px; justify-content:center;'>
                      <a href='admin_detail_pengaduan.php?id={$row['id_pengaduan']}' class='btn-detail'>Detail</a>
                      <a href='../php/hapus_pengaduan.php?id={$row['id_pengaduan']}' class='btn-hapus' onclick='return confirm(\"Hapus data ini?\")'>Hapus</a>
                    </td>
                  </tr>";
            $no++;
          }
          ?>
        </tbody>
      </table>
    </section>
  </main>
</body>
</html>
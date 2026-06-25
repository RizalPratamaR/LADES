<?php
// --- KONEKSI DATABASE ---
include '../php/koneksi.php';
/** @var mysqli $conn */

// --- HITUNG JUMLAH DATA PENGADUAN ---
$belum = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengaduan WHERE status='Belum Ditanggapi'"))['total'];
$proses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengaduan WHERE status='Proses'"))['total'];
$valid = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengaduan WHERE status='Valid'"))['total'];
$pengerjaan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengaduan WHERE status='Pengerjaan'"))['total'];
$selesai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengaduan WHERE status='Selesai'"))['total'];
$tidak_valid = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengaduan WHERE status='Tidak Valid'"))['total'];

// --- HITUNG JUMLAH DATA SARAN ---
$saran_belum = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM saran WHERE status='Belum Ditanggapi'")
)['total'];

$saran_diterima = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM saran WHERE status='Diterima'")
)['total'];

$saran_ditolak = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM saran WHERE status='Ditolak'")
)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | LADES</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="dashboard-body">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sidebar-header">
      <img src="../image/LogoDesa.jpg" alt="Logo Desa" class="logo">
      <h2>LADES</h2>
    </div>
    <nav class="menu">
      <a href="admin.php" class="active">Dashboard</a>
      <a href="admin_pengaduan.php">Pengaduan</a>
      <a href="admin_saran.php">Saran</a>
    </nav>
    <button class="logout-btn" onclick="window.location.href='../index.html'">Logout</button>
  </aside>

  <!-- MAIN CONTENT -->
  <main class="main-content">
    <header class="page-header">
      <h1>Dashboard Pengaduan</h1>
      <p>Selamat datang di Sistem Pengaduan Desa</p>
    </header>

    <section class="dashboard-section">
      <h2>Pengaduan</h2>
      <div class="status-grid">
        <div class="status-card">Belum Ditanggapi<br><span>Jumlah Data: <?= $belum ?></span></div>
        <div class="status-card">Proses<br><span>Jumlah Data: <?= $proses ?></span></div>
        <div class="status-card">Valid<br><span>Jumlah Data: <?= $valid ?></span></div>
        <div class="status-card">Pengerjaan<br><span>Jumlah Data: <?= $pengerjaan ?></span></div>
        <div class="status-card">Selesai<br><span>Jumlah Data: <?= $selesai ?></span></div>
        <div class="status-card">Tidak Valid<br><span>Jumlah Data: <?= $tidak_valid ?></span></div>
      </div>
    </section>

    <section class="dashboard-section">
      <h2>Saran</h2>
      <div class="status-grid">
        <div class="status-card">Belum Ditanggapi<br><span>Jumlah Data: <?= $saran_belum ?></span></div>
        <div class="status-card">Tidak Diterima<br><span>Jumlah Data: <?= $saran_ditolak?></span></div>
        <div class="status-card">Diterima<br><span>Jumlah Data: <?= $saran_diterima ?></span></div>
      </div>
    </section>
  </main>

</body>
</html>
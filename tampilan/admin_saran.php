<?php
include '../php/koneksi.php';
/** @var mysqli $conn */

$filter = isset($_GET['status']) ? $_GET['status'] : '';

$query = "SELECT * FROM saran";

if ($filter != '') {
    $query .= " WHERE status='$filter'";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Saran | LADES</title>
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
        <a href="admin_pengaduan.php">Pengaduan</a>
        <a href="admin_saran.php" class="active">Saran</a>
    </nav>

    <button class="logout-btn"
        onclick="window.location.href='../index.html'">
        Logout
    </button>

</aside>

<main class="main-content">

<header class="page-header">

<h1>Data Saran</h1>

</header>

<section class="dashboard-section">

<form method="get" style="margin-bottom:10px;">

<label class="filter-label">
Filter Berdasarkan Status:
</label>

<select
name="status"
class="filter-select"
onchange="this.form.submit()">

<option value="">Semua</option>

<option <?= $filter=='Belum Ditanggapi'?'selected':'' ?>>
Belum Ditanggapi
</option>

<option <?= $filter=='Diterima'?'selected':'' ?>>
Diterima
</option>

<option <?= $filter=='Ditolak'?'selected':'' ?>>
Ditolak
</option>

</select>

</form>

<table class="table-pengaduan">

<thead>

<tr>

<th>No</th>

<th>Nama Pengirim</th>

<th>No HP</th>

<th>Alamat</th>

<th>Isi Saran</th>

<th>Tanggal</th>

<th>Status</th>

<th>Tanggapan</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($row=mysqli_fetch_assoc($result)){

echo "

<tr>

<td>$no</td>

<td>{$row['namaPengirim']}</td>

<td>{$row['noHp']}</td>

<td>{$row['alamat']}</td>

<td>{$row['isiSaran']}</td>

<td>{$row['tanggal']}</td>

<td>{$row['status']}</td>

<td>{$row['tanggapan']}</td>

<td style='display:flex;gap:5px;justify-content:center;'>

<a
href='admin_detail_saran.php?id={$row['id_saran']}'
class='btn-detail'>
Detail
</a>

<a
href='../php/hapus_saran.php?id={$row['id_saran']}'
class='btn-hapus'
onclick='return confirm(\"Hapus data ini?\")'>
Hapus
</a>

</td>

</tr>

";

$no++;

}

?>

</tbody>

</table>

</section>

</main>

</body>
</html>
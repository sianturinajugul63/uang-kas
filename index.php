<?php
include 'koneksi.php';

$pemasukan = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT SUM(jumlah) AS total FROM transaksi
     WHERE jenis='Pemasukan'"))['total'] ?? 0;

$pengeluaran = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT SUM(jumlah) AS total FROM transaksi
     WHERE jenis='Pengeluaran'"))['total'] ?? 0;

$saldo = $pemasukan - $pengeluaran;

$total_siswa = mysqli_num_rows(mysqli_query($conn,
    "SELECT * FROM siswa"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Uang Kas Kelas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>UANG KAS</h2>
    <a href="index.php">Dashboard</a>
    <a href="siswa.php">Data Siswa</a>
    <a href="pemasukan.php">Pemasukan</a>
    <a href="pengeluaran.php">Pengeluaran</a>
    <a href="laporan.php">Laporan</a>
</div>

<div class="content">
    <h1>Dashboard Uang Kas</h1>
    <p>Selamat datang di aplikasi uang kas kelas.</p>

    <div class="cards">

        <div class="card">
            <h3>Total Saldo</h3>
            <h2>Rp <?= number_format($saldo,0,',','.') ?></h2>
        </div>

        <div class="card">
            <h3>Total Pemasukan</h3>
            <h2>Rp <?= number_format($pemasukan,0,',','.') ?></h2>
        </div>

        <div class="card">
            <h3>Total Pengeluaran</h3>
            <h2>Rp <?= number_format($pengeluaran,0,',','.') ?></h2>
        </div>

        <div class="card">
            <h3>Jumlah Siswa</h3>
            <h2><?= $total_siswa ?> Siswa</h2>
        </div>

    </div>
</div>

</body>
</html>
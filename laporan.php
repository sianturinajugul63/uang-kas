
<?php
include 'koneksi.php';

// Menghitung total pemasukan
$query_masuk = mysqli_query($conn,
    "SELECT SUM(jumlah) AS total FROM transaksi
     WHERE jenis='Pemasukan'");

$pemasukan = mysqli_fetch_assoc($query_masuk)['total'] ?? 0;

// Menghitung total pengeluaran
$query_keluar = mysqli_query($conn,
    "SELECT SUM(jumlah) AS total FROM transaksi
     WHERE jenis='Pengeluaran'");

$pengeluaran = mysqli_fetch_assoc($query_keluar)['total'] ?? 0;

// Menghitung saldo
$saldo = $pemasukan - $pengeluaran;

// Mengambil semua transaksi
$data = mysqli_query($conn,
    "SELECT * FROM transaksi ORDER BY tanggal DESC, id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - Uang Kas</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .laporan-card {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin: 25px 0;
        }

        .laporan-card .card {
            border-left: 5px solid #123c69;
        }

        .laporan-card h2 {
            margin-top: 12px;
            color: #123c69;
        }

        .masuk {
            color: green;
        }

        .keluar {
            color: red;
        }

        .cetak {
            background: #198754;
            margin-bottom: 20px;
        }

        @media print {
            .sidebar, .cetak {
                display: none;
            }

            .content {
                margin: 0;
                width: 100%;
            }
        }

        @media(max-width: 700px) {
            .laporan-card {
                grid-template-columns: 1fr;
            }
        }
    </style>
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

    <h1>Laporan Keuangan</h1>
    <p>Laporan pemasukan dan pengeluaran uang kas kelas.</p>

    <div class="laporan-card">

        <div class="card">
            <h3>Total Pemasukan</h3>
            <h2 class="masuk">
                Rp <?= number_format($pemasukan,0,',','.') ?>
            </h2>
        </div>

        <div class="card">
            <h3>Total Pengeluaran</h3>
            <h2 class="keluar">
                Rp <?= number_format($pengeluaran,0,',','.') ?>
            </h2>
        </div>

        <div class="card">
            <h3>Sisa Saldo</h3>
            <h2>
                Rp <?= number_format($saldo,0,',','.') ?>
            </h2>
        </div>

    </div>

    <button class="cetak" onclick="window.print()">
        Cetak Laporan
    </button>

    <div class="card">

        <h3>Riwayat Transaksi Kas</h3>

        <table width="100%" cellpadding="12">

            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Keterangan</th>
                <th>Jumlah</th>
            </tr>

            <?php $no = 1; ?>

            <?php while ($row = mysqli_fetch_assoc($data)) : ?>

            <tr>
                <td><?= $no++ ?></td>

                <td>
                    <?= date('d-m-Y', strtotime($row['tanggal'])) ?>
                </td>

                <td>
                    <?php if ($row['jenis'] == 'Pemasukan') : ?>
                        <span class="masuk">Pemasukan</span>
                    <?php else : ?>
                        <span class="keluar">Pengeluaran</span>
                    <?php endif; ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['keterangan']) ?>
                </td>

                <td>
                    Rp <?= number_format($row['jumlah'],0,',','.') ?>
                </td>
            </tr>

            <?php endwhile; ?>

        </table>

    </div>

</div>

</body>
</html>

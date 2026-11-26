
<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $tanggal = $_POST['tanggal'];
    $keterangan = trim($_POST['keterangan']);
    $jumlah = (int) $_POST['jumlah'];

    if ($keterangan != '' && $jumlah > 0) {

        $stmt = mysqli_prepare($conn,
            "INSERT INTO transaksi
            (tanggal, jenis, keterangan, jumlah)
            VALUES (?, 'Pengeluaran', ?, ?)");

        mysqli_stmt_bind_param($stmt, "ssi",
            $tanggal, $keterangan, $jumlah);

        mysqli_stmt_execute($stmt);

        header("Location: pengeluaran.php");
        exit;
    }
}

// Mengambil data pengeluaran
$data = mysqli_query($conn,
    "SELECT * FROM transaksi
     WHERE jenis = 'Pengeluaran'
     ORDER BY tanggal DESC, id DESC");

// Menghitung total pengeluaran
$total = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT SUM(jumlah) AS total
     FROM transaksi
     WHERE jenis = 'Pengeluaran'"));

$total_pengeluaran = $total['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengeluaran Kas</title>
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

    <h1>Pengeluaran Kas</h1>
    <p>Kelola data pengeluaran uang kas kelas.</p>

    <div class="card">
        <h3>Total Pengeluaran</h3>
        <h2>Rp <?= number_format($total_pengeluaran, 0, ',', '.') ?></h2>
    </div>

    <form method="POST">
        <h3>Tambah Pengeluaran</h3>

        <label>Tanggal</label>
        <input type="date" name="tanggal"
               value="<?= date('Y-m-d') ?>" required>

        <label>Keterangan</label>
        <input type="text" name="keterangan"
               placeholder="Contoh: Membeli alat tulis" required>

        <label>Jumlah Pengeluaran</label>
        <input type="number" name="jumlah"
               min="1" placeholder="Masukkan jumlah uang" required>

        <button type="submit" name="simpan">
            Simpan Pengeluaran
        </button>
    </form>

    <div class="card">
        <h3>Riwayat Pengeluaran</h3>

        <table width="100%" cellpadding="12">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Jumlah</th>
            </tr>

            <?php $no = 1; ?>

            <?php while ($row = mysqli_fetch_assoc($data)) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                <td><?= htmlspecialchars($row['keterangan']) ?></td>
                <td>
                    Rp <?= number_format($row['jumlah'], 0, ',', '.') ?>
                </td>
            </tr>
            <?php endwhile; ?>

        </table>
    </div>

</div>

</body>
</html>

<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $jumlah = (int)$_POST['jumlah'];

    if ($jumlah > 0) {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO transaksi
            (tanggal, jenis, keterangan, jumlah)
            VALUES (?, 'Pemasukan', ?, ?)");

        mysqli_stmt_bind_param($stmt, "ssi",
            $tanggal, $keterangan, $jumlah);

        mysqli_stmt_execute($stmt);

        header("Location: pemasukan.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pemasukan Kas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="content full">
<h1>Tambah Pemasukan Kas</h1>

<form method="POST">
    <label>Tanggal</label>
    <input type="date" name="tanggal" required>

    <label>Keterangan</label>
    <input type="text" name="keterangan"
           placeholder="Contoh: Kas Andi" required>

    <label>Jumlah Uang</label>
    <input type="number" name="jumlah" min="1" required>

    <button name="simpan">Simpan Pemasukan</button>
</form>

<a href="index.php">Kembali ke Dashboard</a>
</div>

</body>
</html>
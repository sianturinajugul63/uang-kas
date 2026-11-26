
<?php
include 'koneksi.php';

$error = '';

if (isset($_POST['simpan'])) {

    $nama = trim($_POST['nama']);
    $kelas = trim($_POST['kelas']);

    if ($nama == '' || $kelas == '') {
        $error = "Nama dan kelas harus diisi!";
    } else {

        $stmt = mysqli_prepare($conn,
            "INSERT INTO siswa (nama, kelas) VALUES (?, ?)");

        mysqli_stmt_bind_param($stmt, "ss", $nama, $kelas);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: siswa.php");
            exit;
        } else {
            $error = "Gagal menambahkan data siswa!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa - Uang Kas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="content full">

    <h1>Tambah Data Siswa</h1>
    <p>Masukkan data siswa baru.</p>

    <?php if ($error != '') : ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Nama Siswa</label>
        <input type="text" name="nama"
               placeholder="Masukkan nama siswa" required>

        <label>Kelas</label>
        <input type="text" name="kelas"
               placeholder="Contoh: XI RPL 1" required>

        <button type="submit" name="simpan">
            Simpan Data
        </button>

        <a href="siswa.php">Kembali</a>

    </form>

</div>

</body>
</html>

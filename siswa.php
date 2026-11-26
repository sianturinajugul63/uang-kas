
<?php
include 'koneksi.php';

// Tambah data siswa
if (isset($_POST['tambah'])) {
    $nama = trim($_POST['nama']);
    $kelas = trim($_POST['kelas']);

    if ($nama != '' && $kelas != '') {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO siswa (nama, kelas) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $nama, $kelas);
        mysqli_stmt_execute($stmt);

        header("Location: siswa.php");
        exit;
    }
}

// Hapus data siswa
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM siswa WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: siswa.php");
    exit;
}

// Ambil data siswa
$data = mysqli_query($conn, "SELECT * FROM siswa ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - Uang Kas</title>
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

    <h1>Data Siswa</h1>
    <p>Kelola data siswa kelas.</p>

    <form method="POST">
        <h3>Tambah Siswa</h3>

        <label>Nama Siswa</label>
        <input type="text" name="nama"
               placeholder="Masukkan nama siswa" required>

        <label>Kelas</label>
        <input type="text" name="kelas"
               placeholder="Contoh: XI RPL 1" required>

        <button type="submit" name="tambah">
            + Tambah Siswa
        </button>
    </form>

    <div class="card">
        <h3>Daftar Siswa</h3>

        <table width="100%" cellpadding="12">
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1; ?>
            <?php while ($s = mysqli_fetch_assoc($data)) : ?>

            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($s['nama']) ?></td>
                <td><?= htmlspecialchars($s['kelas']) ?></td>
                <td>
                    <a href="edit_siswa.php?id=<?= $s['id'] ?>">
                        Edit
                    </a>

                    |

                    <a href="siswa.php?hapus=<?= $s['id'] ?>"
                       onclick="return confirm('Yakin ingin menghapus siswa ini?')">
                        Hapus
                    </a>
                </td>
            </tr>

            <?php endwhile; ?>

        </table>
    </div>

</div>

</body>
</html>

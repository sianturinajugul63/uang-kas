<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_uang_kas"
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>